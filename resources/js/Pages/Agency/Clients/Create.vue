<template>
  <AppLayout title="إضافة عميل جديد">
    <div class="max-w-3xl mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link :href="route('clients.index')" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></Link>
        <h1 class="page-title">إضافة عميل جديد</h1>
      </div>
      <form @submit.prevent="submit" class="space-y-6">
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">معلومات الشركة</h2>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group col-span-2"><label class="label">اسم الشركة *</label><input v-model="form.company_name" type="text" class="input" :class="{'border-red-500':form.errors.company_name}" required /><p v-if="form.errors.company_name" class="text-red-500 text-xs mt-1">{{ form.errors.company_name }}</p></div>
            <div class="form-group"><label class="label">البريد الإلكتروني</label><input v-model="form.email" type="email" class="input" /></div>
            <div class="form-group"><label class="label">رقم الهاتف</label><input v-model="form.phone" type="tel" class="input" /></div>
            <div class="form-group"><label class="label">الموقع الإلكتروني</label><input v-model="form.website" type="url" class="input" placeholder="https://" /></div>
            <div class="form-group"><label class="label">الدولة</label><input v-model="form.country" type="text" class="input" /></div>
            <div class="form-group col-span-2"><label class="label">العنوان</label><textarea v-model="form.address" rows="2" class="input"></textarea></div>
            <div class="form-group"><label class="label">الرقم الضريبي</label><input v-model="form.tax_number" type="text" class="input" /></div>
            <div class="form-group"><label class="label">القيمة التقديرية</label><input v-model="form.estimated_value" type="number" class="input" min="0" step="0.01" /></div>
          </div>
        </div>
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">جهة الاتصال الرئيسية</h2>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group"><label class="label">الاسم</label><input v-model="form.contact_name" type="text" class="input" /></div>
            <div class="form-group"><label class="label">المرحلة *</label>
              <select v-model="form.stage" class="input" required>
                <option v-for="s in stages" :key="s" :value="s">{{ stageLabel(s) }}</option>
              </select>
            </div>
            <div class="form-group"><label class="label">الفئة</label>
              <select v-model="form.client_category_id" class="input">
                <option value="">بدون فئة</option>
                <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
              </select>
            </div>
            <div class="form-group"><label class="label">المسؤول</label>
              <select v-model="form.assigned_to" class="input">
                <option value="">غير محدد</option>
                <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
              </select>
            </div>
            <div class="form-group col-span-2"><label class="label">ملاحظات</label><textarea v-model="form.notes" rows="3" class="input" placeholder="ملاحظات خاصة عن العميل..."></textarea></div>
          </div>
        </div>
        <div class="flex gap-3 justify-end">
          <Link :href="route('clients.index')" class="btn-secondary">إلغاء</Link>
          <button type="submit" :disabled="form.processing" class="btn-primary">{{ form.processing ? 'جارٍ الحفظ...' : 'حفظ العميل' }}</button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
const props = defineProps({ categories:Array, users:Array, stages:Array });
const form = useForm({ company_name:'', email:'', phone:'', website:'', address:'', country:'', tax_number:'', contact_name:'', stage:'lead', client_category_id:'', assigned_to:'', estimated_value:'', notes:'' });
const stageLabel = (s) => ({lead:'عميل محتمل',prospect:'اهتمام',negotiation:'تفاوض',active:'نشط',completed:'مكتمل',lost:'خسارة'}[s]||s);
const submit = () => form.post(route('clients.store'));
</script>
