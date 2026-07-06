<template>
  <AppLayout title="تعديل المشروع">
    <div class="max-w-3xl mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link :href="route('projects.show', project.id)" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </Link>
        <h1 class="page-title">تعديل المشروع</h1>
      </div>
      <form @submit.prevent="submit" class="space-y-6">
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">معلومات المشروع</h2>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group col-span-2"><label class="label">اسم المشروع *</label><input v-model="form.name" type="text" class="input" :class="{'border-red-500':form.errors.name}" required /><p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p></div>
            <div class="form-group col-span-2"><label class="label">الوصف</label><textarea v-model="form.description" rows="3" class="input"></textarea></div>
            <div class="form-group"><label class="label">العميل</label><select v-model="form.client_id" class="input"><option value="">بدون عميل</option><option v-for="c in clients" :key="c.id" :value="c.id">{{ c.company_name }}</option></select></div>
            <div class="form-group"><label class="label">الحالة *</label><select v-model="form.status" class="input" required><option value="planning">تخطيط</option><option value="active">نشط</option><option value="on_hold">معلق</option><option value="review">مراجعة</option><option value="completed">مكتمل</option><option value="cancelled">ملغى</option></select></div>
            <div class="form-group"><label class="label">الأولوية *</label><select v-model="form.priority" class="input" required><option value="low">منخفضة</option><option value="medium">متوسطة</option><option value="high">عالية</option><option value="critical">حرجة</option></select></div>
            <div class="form-group"><label class="label">العملة</label><select v-model="form.currency" class="input"><option value="USD">USD</option><option value="SAR">SAR</option><option value="AED">AED</option><option value="KWD">KWD</option></select></div>
            <div class="form-group"><label class="label">الميزانية</label><input v-model="form.budget" type="number" class="input" min="0" step="0.01" /></div>
            <div class="form-group"><label class="label">تاريخ البداية</label><input v-model="form.start_date" type="date" class="input" /></div>
            <div class="form-group"><label class="label">تاريخ الانتهاء</label><input v-model="form.end_date" type="date" class="input" /></div>
          </div>
        </div>
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">أعضاء الفريق</h2>
          <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            <label v-for="u in users" :key="u.id" :class="['flex items-center gap-3 p-3 border-2 rounded-xl cursor-pointer transition-colors', form.member_ids.includes(u.id) ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-gray-300']">
              <input type="checkbox" :value="u.id" v-model="form.member_ids" class="sr-only" />
              <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-sm font-bold text-indigo-700 flex-shrink-0">{{ u.name.charAt(0) }}</div>
              <span class="text-sm font-medium text-gray-700">{{ u.name }}</span>
              <svg v-if="form.member_ids.includes(u.id)" class="w-4 h-4 text-indigo-600 ms-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            </label>
          </div>
        </div>
        <div class="flex gap-3 justify-end">
          <Link :href="route('projects.show', project.id)" class="btn-secondary">إلغاء</Link>
          <button type="submit" :disabled="form.processing" class="btn-primary">{{ form.processing ? 'جارٍ الحفظ...' : 'حفظ التغييرات' }}</button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
const props = defineProps({ project: Object, clients: Array, users: Array });
const form = useForm({
  name: props.project.name, description: props.project.description || '',
  client_id: props.project.client_id || '', status: props.project.status,
  priority: props.project.priority, currency: props.project.currency || 'USD',
  budget: props.project.budget || '', start_date: props.project.start_date?.slice(0,10) || '',
  end_date: props.project.end_date?.slice(0,10) || '',
  member_ids: props.project.members?.map(m => m.id) || []
});
const submit = () => form.put(route('projects.update', props.project.id));
</script>
