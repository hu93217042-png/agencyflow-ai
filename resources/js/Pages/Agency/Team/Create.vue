<template>
  <AppLayout title="دعوة عضو جديد">
    <div class="max-w-xl mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link :href="route('team.index')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </Link>
        <h1 class="page-title">دعوة عضو جديد</h1>
      </div>
      <form @submit.prevent="submit" class="space-y-6">
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">معلومات العضو</h2>
          <div class="form-group">
            <label class="label">الاسم الكامل *</label>
            <input v-model="form.name" type="text" class="input" :class="{'border-red-500':form.errors.name}" required />
            <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
          </div>
          <div class="form-group">
            <label class="label">البريد الإلكتروني *</label>
            <input v-model="form.email" type="email" class="input" :class="{'border-red-500':form.errors.email}" required />
            <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
          </div>
          <div class="form-group">
            <label class="label">كلمة المرور *</label>
            <input v-model="form.password" type="password" class="input" :class="{'border-red-500':form.errors.password}" required autocomplete="new-password" />
            <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</p>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group">
              <label class="label">الدور *</label>
              <select v-model="form.role" class="input" required>
                <option value="employee">موظف</option>
                <option value="agency-owner">مالك الوكالة</option>
              </select>
            </div>
            <div class="form-group">
              <label class="label">المسمى الوظيفي</label>
              <input v-model="form.job_title" type="text" class="input" placeholder="مثال: مطور واجهة أمامية" />
            </div>
          </div>
          <div class="form-group">
            <label class="label">سعر الساعة ($)</label>
            <input v-model.number="form.hourly_rate" type="number" class="input" min="0" step="0.01" placeholder="0.00" />
          </div>
        </div>

        <div class="card bg-blue-50 border-blue-200 p-4 flex gap-3">
          <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
          <p class="text-sm text-blue-700">سيتم إنشاء حساب للعضو في وكالتك مباشرة. يمكنه تسجيل الدخول باستخدام البريد الإلكتروني وكلمة المرور التي ستحددها.</p>
        </div>

        <div class="flex gap-3 justify-end">
          <Link :href="route('team.index')" class="btn-secondary">إلغاء</Link>
          <button type="submit" :disabled="form.processing" class="btn-primary">
            <svg v-if="!form.processing" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            {{ form.processing ? 'جارٍ الإنشاء...' : 'إضافة العضو' }}
          </button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
const form = useForm({ name: '', email: '', password: '', role: 'employee', job_title: '', hourly_rate: '' });
const submit = () => form.post(route('team.store'));
</script>
