<template>
  <AppLayout title="تعديل العميل">
    <div class="max-w-3xl mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link :href="route('clients.show', client.id)" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </Link>
        <h1 class="page-title">تعديل: {{ client.company_name }}</h1>
      </div>
      <form @submit.prevent="submit" class="space-y-6">
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">معلومات الشركة</h2>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group col-span-2"><label class="label">اسم الشركة *</label><input v-model="form.company_name" type="text" class="input" required /></div>
            <div class="form-group"><label class="label">البريد الإلكتروني</label><input v-model="form.email" type="email" class="input" /></div>
            <div class="form-group"><label class="label">الهاتف</label><input v-model="form.phone" type="text" class="input" /></div>
            <div class="form-group"><label class="label">الموقع الإلكتروني</label><input v-model="form.website" type="url" class="input" placeholder="https://" /></div>
            <div class="form-group"><label class="label">مرحلة العميل</label>
              <select v-model="form.stage" class="input">
                <option value="lead">عميل محتمل</option><option value="prospect">تحت المتابعة</option>
                <option value="proposal">عرض سعر</option><option value="negotiation">تفاوض</option>
                <option value="active">عميل نشط</option><option value="inactive">غير نشط</option>
              </select>
            </div>
            <div class="form-group"><label class="label">الفئة</label>
              <select v-model="form.client_category_id" class="input"><option value="">بدون فئة</option><option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option></select>
            </div>
            <div class="form-group"><label class="label">المسؤول</label>
              <select v-model="form.assigned_to" class="input"><option value="">غير محدد</option><option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option></select>
            </div>
            <div class="form-group"><label class="label">الدولة</label><input v-model="form.country" type="text" class="input" /></div>
            <div class="form-group"><label class="label">المدينة</label><input v-model="form.city" type="text" class="input" /></div>
            <div class="form-group col-span-2"><label class="label">العنوان</label><input v-model="form.address" type="text" class="input" /></div>
            <div class="form-group col-span-2"><label class="label">ملاحظات</label><textarea v-model="form.notes" rows="3" class="input"></textarea></div>
          </div>
        </div>
        <div class="flex gap-3 justify-end">
          <Link :href="route('clients.show', client.id)" class="btn-secondary">إلغاء</Link>
          <button type="submit" :disabled="form.processing" class="btn-primary">{{ form.processing ? 'جارٍ الحفظ...' : 'حفظ التغييرات' }}</button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
const props = defineProps({ client: Object, categories: Array, users: Array, stages: Array });
const form = useForm({
  company_name: props.client.company_name, email: props.client.email || '',
  phone: props.client.phone || '', website: props.client.website || '',
  stage: props.client.stage, client_category_id: props.client.client_category_id || '',
  assigned_to: props.client.assigned_to || '', country: props.client.country || '',
  city: props.client.city || '', address: props.client.address || '',
  notes: props.client.notes || ''
});
const submit = () => form.put(route('clients.update', props.client.id));
</script>
