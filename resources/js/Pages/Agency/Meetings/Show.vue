<template>
  <AppLayout :title="meeting.title">
    <div class="max-w-4xl mx-auto space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
          <Link :href="route('meetings.index')" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
          </Link>
          <div>
            <h1 class="page-title">{{ meeting.title }}</h1>
            <p class="page-subtitle">{{ formatDateTime(meeting.starts_at) }}</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <span :class="statusBadge(meeting.status)" class="badge">{{ statusLabel(meeting.status) }}</span>
          <a v-if="meeting.meeting_url" :href="meeting.meeting_url" target="_blank" class="btn-success btn-sm">انضم للاجتماع</a>
          <Link :href="route('meetings.edit', meeting.id)" class="btn-secondary btn-sm">تعديل</Link>
          <Link :href="route('meetings.destroy', meeting.id)" method="delete" as="button" class="btn-danger btn-sm" onclick="return confirm('حذف الاجتماع؟')">حذف</Link>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Details Card -->
          <div class="card space-y-4">
            <h3 class="font-semibold text-gray-900 border-b pb-3">تفاصيل الاجتماع</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
              <div><p class="text-gray-500 mb-1">تاريخ البدء</p><p class="font-medium text-gray-900">{{ formatDateTime(meeting.starts_at) }}</p></div>
              <div><p class="text-gray-500 mb-1">تاريخ الانتهاء</p><p class="font-medium text-gray-900">{{ meeting.ends_at ? formatDateTime(meeting.ends_at) : '—' }}</p></div>
              <div><p class="text-gray-500 mb-1">المنصة</p>
                <span :class="['badge', providerBadge(meeting.provider)]">{{ providerLabel(meeting.provider) }}</span>
              </div>
              <div v-if="meeting.project"><p class="text-gray-500 mb-1">المشروع</p><Link :href="route('projects.show', meeting.project.id)" class="text-indigo-600 hover:underline font-medium">{{ meeting.project.name }}</Link></div>
              <div v-if="meeting.client"><p class="text-gray-500 mb-1">العميل</p><Link :href="route('clients.show', meeting.client.id)" class="text-indigo-600 hover:underline font-medium">{{ meeting.client.company_name }}</Link></div>
            </div>
            <div v-if="meeting.description">
              <p class="text-gray-500 text-sm mb-2">الأجندة / الوصف</p>
              <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-700 leading-relaxed">{{ meeting.description }}</div>
            </div>
            <div v-if="meeting.meeting_url" class="flex items-center gap-3 p-3 bg-indigo-50 rounded-xl">
              <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
              <a :href="meeting.meeting_url" target="_blank" class="text-sm text-indigo-700 hover:underline font-medium truncate">{{ meeting.meeting_url }}</a>
              <button @click="copyLink" class="text-xs text-indigo-600 hover:underline ms-auto flex-shrink-0">نسخ الرابط</button>
            </div>
          </div>

          <!-- Notes / Summary -->
          <div class="card">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-900">ملاحظات ومحضر الاجتماع</h3>
              <button v-if="meeting.status==='completed'" @click="aiSummarize" :disabled="summarizing" class="btn-secondary btn-sm gap-1.5">
                <svg class="w-4 h-4 text-purple-500" fill="currentColor" viewBox="0 0 20 20"><path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM6.293 6.707a1 1 0 011.414-1.414l.707.707A1 1 0 116.293 7.414l-.707-.707zM3 11a1 1 0 011-1h1a1 1 0 110 2H4a1 1 0 01-1-1zm10 0a1 1 0 011-1h1a1 1 0 110 2h-1a1 1 0 01-1-1z"/></svg>
                {{ summarizing ? 'جارٍ التلخيص...' : 'تلخيص بالذكاء الاصطناعي' }}
              </button>
            </div>
            <div v-if="editingNotes">
              <textarea v-model="notesText" rows="8" class="input mb-3" placeholder="اكتب ملاحظاتك ومحضر الاجتماع هنا..."></textarea>
              <div class="flex gap-2 justify-end">
                <button @click="editingNotes=false" class="btn-secondary btn-sm">إلغاء</button>
                <button @click="saveNotes" class="btn-primary btn-sm">حفظ الملاحظات</button>
              </div>
            </div>
            <div v-else>
              <div v-if="meeting.notes" class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap bg-gray-50 rounded-xl p-4">{{ meeting.notes }}</div>
              <p v-else class="text-sm text-gray-400 text-center py-6">لا توجد ملاحظات بعد</p>
              <button @click="startEditNotes" class="btn-secondary btn-sm mt-3">{{ meeting.notes ? 'تعديل الملاحظات' : 'إضافة ملاحظات' }}</button>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-4">
          <!-- Status -->
          <div class="card">
            <h3 class="font-semibold text-gray-900 border-b pb-2 mb-3">تحديث الحالة</h3>
            <div class="space-y-1">
              <button v-for="s in statuses" :key="s.key" @click="updateStatus(s.key)" :class="['w-full text-right px-3 py-2 rounded-lg text-sm transition-colors', meeting.status===s.key ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-50']">{{ s.label }}</button>
            </div>
          </div>

          <!-- Attendees -->
          <div class="card">
            <h3 class="font-semibold text-gray-900 border-b pb-2 mb-3">الحضور ({{ meeting.attendees?.length || 0 }})</h3>
            <div v-if="meeting.attendees?.length" class="space-y-3">
              <div v-for="a in meeting.attendees" :key="a.id" class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-sm font-bold text-indigo-700">{{ a.user?.name?.charAt(0) || '?' }}</div>
                <div>
                  <p class="text-sm font-medium text-gray-900">{{ a.user?.name }}</p>
                  <div class="flex items-center gap-1">
                    <span :class="['w-1.5 h-1.5 rounded-full', a.status==='accepted'?'bg-green-500':a.status==='declined'?'bg-red-500':'bg-yellow-400']"></span>
                    <span class="text-xs text-gray-400">{{ {pending:'في الانتظار',accepted:'قبل',declined:'رفض'}[a.status]||a.status }}</span>
                  </div>
                </div>
              </div>
            </div>
            <p v-else class="text-sm text-gray-400 text-center py-4">لا يوجد حضور</p>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
const props = defineProps({ meeting: Object });
const editingNotes = ref(false);
const notesText = ref(props.meeting.notes || '');
const summarizing = ref(false);
const statuses = [
  { key: 'scheduled', label: 'مجدول' }, { key: 'completed', label: 'مكتمل' }, { key: 'cancelled', label: 'ملغى' },
];
const formatDateTime = (d) => d ? new Date(d).toLocaleString('ar-SA', { dateStyle: 'medium', timeStyle: 'short' }) : '—';
const statusBadge = (s) => ({ scheduled: 'badge-blue', completed: 'badge-green', cancelled: 'badge-red' }[s] || 'badge-gray');
const statusLabel = (s) => ({ scheduled: 'مجدول', completed: 'مكتمل', cancelled: 'ملغى' }[s] || s);
const providerBadge = (p) => ({ zoom: 'badge-blue', google_meet: 'badge-green', teams: 'badge-purple', none: 'badge-gray' }[p] || 'badge-gray');
const providerLabel = (p) => ({ zoom: 'Zoom', google_meet: 'Google Meet', teams: 'Teams', none: 'بدون منصة', other: 'أخرى' }[p] || p);
const updateStatus = (status) => router.patch(route('meetings.update', props.meeting.id), { status }, { preserveScroll: true });
const startEditNotes = () => { notesText.value = props.meeting.notes || ''; editingNotes.value = true; };
const saveNotes = () => router.patch(route('meetings.update', props.meeting.id), { notes: notesText.value }, { preserveScroll: true, onSuccess: () => editingNotes.value = false });
const aiSummarize = () => { summarizing.value = true; router.post(route('meetings.summarize', props.meeting.id), {}, { onFinish: () => summarizing.value = false }); };
const copyLink = () => navigator.clipboard.writeText(props.meeting.meeting_url);
</script>
