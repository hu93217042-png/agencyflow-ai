<template>
  <AppLayout title="تعديل الاجتماع">
    <div class="max-w-2xl mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link :href="route('meetings.show', meeting.id)" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </Link>
        <h1 class="page-title">تعديل الاجتماع</h1>
      </div>
      <form @submit.prevent="submit" class="space-y-6">
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">تفاصيل الاجتماع</h2>
          <div class="form-group"><label class="label">عنوان الاجتماع *</label><input v-model="form.title" type="text" class="input" required /></div>
          <div class="form-group"><label class="label">الوصف / الأجندة</label><textarea v-model="form.description" rows="3" class="input"></textarea></div>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group"><label class="label">تاريخ ووقت البدء *</label><input v-model="form.starts_at" type="datetime-local" class="input" required /></div>
            <div class="form-group"><label class="label">تاريخ ووقت الانتهاء</label><input v-model="form.ends_at" type="datetime-local" class="input" /></div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group"><label class="label">المنصة</label>
              <select v-model="form.provider" class="input">
                <option value="none">بدون منصة</option><option value="zoom">Zoom</option>
                <option value="google_meet">Google Meet</option><option value="teams">Microsoft Teams</option><option value="other">أخرى</option>
              </select>
            </div>
            <div class="form-group"><label class="label">رابط الاجتماع</label><input v-model="form.meeting_url" type="url" class="input" placeholder="https://" /></div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group"><label class="label">الحالة</label>
              <select v-model="form.status" class="input"><option value="scheduled">مجدول</option><option value="completed">مكتمل</option><option value="cancelled">ملغى</option></select>
            </div>
            <div class="form-group"><label class="label">المشروع</label>
              <select v-model="form.project_id" class="input"><option value="">بدون مشروع</option><option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option></select>
            </div>
          </div>
          <div class="form-group"><label class="label">ملاحظات / محضر الاجتماع</label><textarea v-model="form.notes" rows="4" class="input"></textarea></div>
        </div>
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">الحضور</h2>
          <div class="grid grid-cols-2 gap-3">
            <label v-for="u in users" :key="u.id" :class="['flex items-center gap-3 p-3 border-2 rounded-xl cursor-pointer transition-colors', form.attendee_ids.includes(u.id) ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-gray-300']">
              <input type="checkbox" :value="u.id" v-model="form.attendee_ids" class="sr-only" />
              <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-sm font-bold text-indigo-700">{{ u.name.charAt(0) }}</div>
              <span class="text-sm font-medium text-gray-700">{{ u.name }}</span>
            </label>
          </div>
        </div>
        <div class="flex gap-3 justify-end">
          <Link :href="route('meetings.show', meeting.id)" class="btn-secondary">إلغاء</Link>
          <button type="submit" :disabled="form.processing" class="btn-primary">{{ form.processing ? 'جارٍ الحفظ...' : 'حفظ التغييرات' }}</button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
const props = defineProps({ meeting: Object, projects: Array, users: Array });
const toLocal = (d) => d ? new Date(new Date(d).getTime() - new Date(d).getTimezoneOffset() * 60000).toISOString().slice(0, 16) : '';
const form = useForm({
  title: props.meeting.title, description: props.meeting.description || '',
  starts_at: toLocal(props.meeting.starts_at), ends_at: toLocal(props.meeting.ends_at),
  provider: props.meeting.provider || 'none', meeting_url: props.meeting.meeting_url || '',
  status: props.meeting.status, project_id: props.meeting.project_id || '',
  notes: props.meeting.notes || '',
  attendee_ids: props.meeting.attendees?.map(a => a.user_id) || [],
});
const submit = () => form.put(route('meetings.update', props.meeting.id));
</script>
