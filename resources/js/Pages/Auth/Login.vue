<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center p-4" dir="rtl">
    <div class="w-full max-w-md">
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
          <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z"/></svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">AgencyFlow AI</h1>
        <p class="text-gray-500 mt-2">منصة إدارة الوكالات المدعومة بالذكاء الاصطناعي</p>
      </div>
      <div class="card shadow-xl">
        <h2 class="text-xl font-bold text-gray-900 mb-6">تسجيل الدخول</h2>
        <div v-if="status" class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg">{{ status }}</div>
        <form @submit.prevent="submit" class="space-y-4">
          <div class="form-group">
            <label class="label">البريد الإلكتروني</label>
            <input v-model="form.email" type="email" class="input" :class="{'border-red-500':form.errors.email}" placeholder="you@example.com" required autocomplete="email" />
            <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
          </div>
          <div class="form-group">
            <label class="label">كلمة المرور</label>
            <input v-model="form.password" type="password" class="input" :class="{'border-red-500':form.errors.password}" placeholder="••••••••" required autocomplete="current-password" />
            <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</p>
          </div>
          <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
              <input v-model="form.remember" type="checkbox" class="rounded border-gray-300 text-indigo-600" />
              <span class="text-sm text-gray-600">تذكرني</span>
            </label>
            <Link v-if="canResetPassword" :href="route('password.request')" class="text-sm text-indigo-600 hover:underline">نسيت كلمة المرور؟</Link>
          </div>
          <button type="submit" :disabled="form.processing" class="btn-primary w-full py-3">
            <svg v-if="form.processing" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            {{ form.processing ? 'جارٍ الدخول...' : 'تسجيل الدخول' }}
          </button>
        </form>
        <p class="text-center text-sm text-gray-500 mt-6">ليس لديك حساب؟ <Link :href="route('register')" class="text-indigo-600 font-medium hover:underline">إنشاء حساب مجاني</Link></p>
      </div>
      <p class="text-center text-xs text-gray-400 mt-6">© {{ new Date().getFullYear() }} AgencyFlow AI. جميع الحقوق محفوظة.</p>
    </div>
  </div>
</template>
<script setup>
import { useForm, Link } from '@inertiajs/vue3';
defineProps({ canResetPassword:Boolean, status:String });
const form = useForm({ email:'', password:'', remember:false });
const submit = () => form.post(route('login'), { onFinish:()=>form.reset('password') });
</script>
