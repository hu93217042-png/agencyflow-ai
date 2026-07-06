<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center p-4" dir="rtl">
    <div class="w-full max-w-md">
      <div class="text-center mb-8"><h1 class="text-2xl font-bold text-gray-900">نسيت كلمة المرور؟</h1><p class="text-gray-500 mt-2">أدخل بريدك الإلكتروني وسنرسل لك رابط إعادة التعيين</p></div>
      <div class="card shadow-xl">
        <div v-if="status" class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg">{{ status }}</div>
        <form @submit.prevent="submit" class="space-y-4">
          <div class="form-group"><label class="label">البريد الإلكتروني</label><input v-model="form.email" type="email" class="input" :class="{'border-red-500':form.errors.email}" required /><p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p></div>
          <button type="submit" :disabled="form.processing" class="btn-primary w-full py-3">{{ form.processing ? 'جارٍ الإرسال...' : 'إرسال رابط إعادة التعيين' }}</button>
        </form>
        <p class="text-center text-sm text-gray-500 mt-4"><Link :href="route('login')" class="text-indigo-600 hover:underline">العودة لتسجيل الدخول</Link></p>
      </div>
    </div>
  </div>
</template>
<script setup>
import { Link, useForm } from '@inertiajs/vue3';
defineProps({ status:String });
const form = useForm({ email:'' });
const submit = () => form.post(route('password.email'));
</script>
