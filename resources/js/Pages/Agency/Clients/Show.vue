<template>
  <AppLayout :title="client.company_name">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
          <Link :href="route('clients.index')" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
          </Link>
          <div>
            <h1 class="page-title">{{ client.company_name }}</h1>
            <p class="page-subtitle">{{ client.email }}</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <span :class="stageBadge(client.stage)" class="badge">{{ stageLabel(client.stage) }}</span>
          <Link :href="route('clients.edit', client.id)" class="btn-secondary btn-sm">تعديل</Link>
          <Link :href="route('clients.destroy', client.id)" method="delete" as="button" class="btn-danger btn-sm" onclick="return confirm('حذف العميل؟')">حذف</Link>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Projects -->
          <div class="card">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-900">المشاريع</h3>
              <Link :href="route('projects.create')" class="btn-primary btn-sm">+ مشروع جديد</Link>
            </div>
            <div v-if="client.projects?.length" class="space-y-3">
              <div v-for="p in client.projects" :key="p.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div>
                  <Link :href="route('projects.show', p.id)" class="font-medium text-gray-900 hover:text-indigo-600">{{ p.name }}</Link>
                  <div class="flex items-center gap-2 mt-1">
                    <div class="w-24 bg-gray-200 rounded-full h-1.5"><div class="bg-indigo-500 h-1.5 rounded-full" :style="`width:${p.progress}%`"></div></div>
                    <span class="text-xs text-gray-400">{{ p.progress }}%</span>
                  </div>
                </div>
                <span :class="statusBadge(p.status)" class="badge text-xs">{{ statusLabel(p.status) }}</span>
              </div>
            </div>
            <p v-else class="text-sm text-gray-400 text-center py-8">لا توجد مشاريع لهذا العميل</p>
          </div>

          <!-- Invoices -->
          <div class="card">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-900">الفواتير</h3>
              <Link :href="route('invoices.create')" class="btn-primary btn-sm">+ فاتورة جديدة</Link>
            </div>
            <div v-if="client.invoices?.length" class="space-y-3">
              <div v-for="inv in client.invoices" :key="inv.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div>
                  <Link :href="route('invoices.show', inv.id)" class="font-mono font-medium text-indigo-600 hover:underline">{{ inv.invoice_number }}</Link>
                  <p class="text-xs text-gray-400 mt-0.5">{{ new Date(inv.issue_date).toLocaleDateString('ar-SA') }}</p>
                </div>
                <div class="text-right">
                  <p class="font-semibold text-gray-900">{{ Number(inv.total).toLocaleString() }} {{ inv.currency }}</p>
                  <span :class="invBadge(inv.status)" class="badge text-xs">{{ invLabel(inv.status) }}</span>
                </div>
              </div>
            </div>
            <p v-else class="text-sm text-gray-400 text-center py-8">لا توجد فواتير لهذا العميل</p>
          </div>

          <!-- Activity -->
          <div class="card">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-900">سجل النشاط</h3>
              <button @click="showNoteForm=!showNoteForm" class="btn-secondary btn-sm">+ ملاحظة</button>
            </div>
            <div v-if="showNoteForm" class="mb-4 p-4 bg-gray-50 rounded-xl">
              <textarea v-model="noteText" rows="3" class="input mb-2" placeholder="اكتب ملاحظتك هنا..."></textarea>
              <div class="flex gap-2 justify-end">
                <button @click="showNoteForm=false" class="btn-secondary btn-sm">إلغاء</button>
                <button @click="submitNote" class="btn-primary btn-sm">حفظ</button>
              </div>
            </div>
            <div v-if="client.activities?.length" class="space-y-4">
              <div v-for="a in client.activities" :key="a.id" class="flex gap-3">
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700 flex-shrink-0">{{ a.user?.name?.charAt(0) }}</div>
                <div>
                  <p class="text-sm text-gray-900">{{ a.description }}</p>
                  <p class="text-xs text-gray-400 mt-0.5">{{ a.user?.name }} · {{ new Date(a.created_at).toLocaleDateString('ar-SA') }}</p>
                </div>
              </div>
            </div>
            <p v-else-if="!showNoteForm" class="text-sm text-gray-400 text-center py-8">لا يوجد نشاط مسجل</p>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-4">
          <!-- Contact Info -->
          <div class="card space-y-3">
            <h3 class="font-semibold text-gray-900 border-b pb-2">معلومات التواصل</h3>
            <div class="space-y-2 text-sm">
              <div v-if="client.email" class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg><a :href="`mailto:${client.email}`" class="text-indigo-600 hover:underline truncate">{{ client.email }}</a></div>
              <div v-if="client.phone" class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>{{ client.phone }}</span></div>
              <div v-if="client.website" class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg><a :href="client.website" target="_blank" class="text-indigo-600 hover:underline truncate">{{ client.website }}</a></div>
              <div v-if="client.country" class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg><span>{{ client.city ? client.city+', ' : '' }}{{ client.country }}</span></div>
            </div>
          </div>

          <!-- Stage -->
          <div class="card">
            <h3 class="font-semibold text-gray-900 border-b pb-2 mb-3">مرحلة العميل</h3>
            <div class="space-y-2">
              <div v-for="s in stages" :key="s.key" :class="['flex items-center gap-2 p-2 rounded-lg cursor-pointer transition-colors text-sm', client.stage===s.key ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-500 hover:bg-gray-50']" @click="updateStage(s.key)">
                <div :class="['w-2 h-2 rounded-full', client.stage===s.key ? 'bg-indigo-500' : 'bg-gray-300']"></div>
                {{ s.label }}
              </div>
            </div>
          </div>

          <!-- Contacts -->
          <div class="card">
            <h3 class="font-semibold text-gray-900 border-b pb-2 mb-3">جهات الاتصال</h3>
            <div v-if="client.contacts?.length" class="space-y-3">
              <div v-for="c in client.contacts" :key="c.id" class="text-sm">
                <p class="font-medium text-gray-900">{{ c.name }}</p>
                <p class="text-gray-400 text-xs">{{ c.position }}</p>
                <a v-if="c.email" :href="`mailto:${c.email}`" class="text-indigo-600 hover:underline text-xs">{{ c.email }}</a>
              </div>
            </div>
            <p v-else class="text-sm text-gray-400 text-center py-4">لا توجد جهات اتصال</p>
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
const props = defineProps({ client: Object });
const showNoteForm = ref(false);
const noteText = ref('');
const stages = [
  { key:'lead', label:'عميل محتمل' }, { key:'prospect', label:'تحت المتابعة' },
  { key:'proposal', label:'عرض سعر' }, { key:'negotiation', label:'تفاوض' },
  { key:'active', label:'عميل نشط' }, { key:'inactive', label:'غير نشط' },
];
const stageBadge = (s) => ({ lead:'badge-gray', prospect:'badge-blue', proposal:'badge-yellow', negotiation:'badge-purple', active:'badge-green', inactive:'badge-gray' }[s]||'badge-gray');
const stageLabel = (s) => stages.find(st=>st.key===s)?.label || s;
const statusBadge = (s) => ({ planning:'badge-gray', active:'badge-blue', on_hold:'badge-yellow', review:'badge-purple', completed:'badge-green', cancelled:'badge-red' }[s]||'badge-gray');
const statusLabel = (s) => ({ planning:'تخطيط', active:'نشط', on_hold:'معلق', review:'مراجعة', completed:'مكتمل', cancelled:'ملغى' }[s]||s);
const invBadge = (s) => ({ draft:'badge-gray', sent:'badge-blue', paid:'badge-green', overdue:'badge-red' }[s]||'badge-gray');
const invLabel = (s) => ({ draft:'مسودة', sent:'مُرسلة', paid:'مدفوعة', overdue:'متأخرة' }[s]||s);
const updateStage = (stage) => router.patch(route('clients.stage', props.client.id), { stage });
const submitNote = () => {
  if (!noteText.value.trim()) return;
  router.post(route('clients.notes', props.client.id), { text: noteText.value }, {
    onSuccess: () => { noteText.value = ''; showNoteForm.value = false; }
  });
};
</script>
