<template>
  <AppLayout title="اجتماع جديد">
    <div class="max-w-2xl mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link :href="route('meetings.index')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </Link>
        <h1 class="page-title">اجتماع جديد</h1>
      </div>
      <form @submit.prevent="submit" class="space-y-6">
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">تفاصيل الاجتماع</h2>
          <div class="form-group"><label class="label">عنوان الاجتماع *</label><input v-model="form.title" type="text" class="input" :class="{'border-red-500':form.errors.title}" required /><p v-if="form.errors.title" class="text-red-500 text-xs mt-1">{{ form.errors.title }}</p></div>
          <div class="form-group"><label class="label">الوصف / الأجندة</label><textarea v-model="form.description" rows="3" class="input" placeholder="ما الذي سيُناقش في هذا الاجتماع؟"></textarea></div>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group"><label class="label">تاريخ ووقت البدء *</label><input v-model="form.starts_at" type="datetime-local" class="input" required /></div>
            <div class="form-group"><label class="label">تاريخ ووقت الانتهاء</label><input v-model="form.ends_at" type="datetime-local" class="input" /></div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group"><label class="label">المنصة</label>
              <select v-model="form.provider" class="input">
                <option value="none">بدون منصة</option>
                <option value="zoom">Zoom</option>
                <option value="google_meet">Google Meet</option>
                <option value="teams">Microsoft Teams</option>
                <option value="other">أخرى</option>
              </select>
            </div>
            <div class="form-group" v-if="form.provider !== 'none'"><label class="label">رابط الاجتماع</label><input v-model="form.meeting_url" type="url" class="input" placeholder="https://" /></div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group"><label class="label">المشروع المرتبط</label>
              <select v-model="form.project_id" class="input"><option value="">بدون مشروع</option><option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option></select>
            </div>
            <div class="form-group"><label class="label">العميل المرتبط</label>
              <select v-model="form.client_id" class="input"><option value="">بدون عميل</option><option v-for="c in clients" :key="c.id" :value="c.id">{{ c.company_name }}</option></select>
            </div>
          </div>
        </div>

        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">الحضور</h2>
          <div class="grid grid-cols-2 gap-3">
            <label v-for="u in users" :key="u.id" :class="['flex items-center gap-3 p-3 border-2 rounded-xl cursor-pointer transition-colors', form.attendee_ids.includes(u.id) ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-gray-300']">
              <input type="checkbox" :value="u.id" v-model="form.attendee_ids" class="sr-only" />
              <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-sm font-bold text-indigo-700 flex-shrink-0">{{ u.name.charAt(0) }}</div>
              <span class="text-sm font-medium text-gray-700">{{ u.name }}</span>
              <svg v-if="form.attendee_ids.includes(u.id)" class="w-4 h-4 text-indigo-600 ms-auto flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            </label>
          </div>
        </div>

        <div class="flex gap-3 justify-end">
          <Link :href="route('meetings.index')" class="btn-secondary">إلغاء</Link>
          <button type="submit" :disabled="form.processing" class="btn-primary">{{ form.processing ? 'جارٍ الإنشاء...' : 'إنشاء الاجتماع' }}</button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
const props = defineProps({ projects: Array, clients: Array, users: Array });
const now = new Date();
now.setMinutes(Math.ceil(now.getMinutes() / 15) * 15, 0, 0);
const later = new Date(now.getTime() + 60 * 60 * 1000);
const toLocal = (d) => new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
const form = useForm({
  title: '', description: '', starts_at: toLocal(now), ends_at: toLocal(later),
  provider: 'none', meeting_url: '', project_id: '', client_id: '', attendee_ids: [],
});
const submit = () => form.post(route('meetings.store'));
</script>
