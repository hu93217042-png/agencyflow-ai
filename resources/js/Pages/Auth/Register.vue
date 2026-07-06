<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center p-4" dir="rtl">
    <div class="w-full max-w-lg">
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
          <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z"/></svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">إنشاء حساب جديد</h1>
        <p class="text-gray-500 mt-2">ابدأ تجربتك المجانية لمدة 14 يوماً</p>
      </div>
      <div class="card shadow-xl">
        <form @submit.prevent="submit" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group">
              <label class="label">اسمك الكامل</label>
              <input v-model="form.name" type="text" class="input" :class="{'border-red-500':form.errors.name}" placeholder="محمد العمري" required />
              <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
            </div>
            <div class="form-group">
              <label class="label">اسم الوكالة / الشركة</label>
              <input v-model="form.agency_name" type="text" class="input" :class="{'border-red-500':form.errors.agency_name}" placeholder="وكالة الإبداع" required />
              <p v-if="form.errors.agency_name" class="text-red-500 text-xs mt-1">{{ form.errors.agency_name }}</p>
            </div>
          </div>
          <div class="form-group">
            <label class="label">البريد الإلكتروني</label>
            <input v-model="form.email" type="email" class="input" :class="{'border-red-500':form.errors.email}" placeholder="you@yourcompany.com" required />
            <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group">
              <label class="label">كلمة المرور</label>
              <input v-model="form.password" type="password" class="input" :class="{'border-red-500':form.errors.password}" placeholder="8 أحرف على الأقل" required />
              <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</p>
            </div>
            <div class="form-group">
              <label class="label">تأكيد كلمة المرور</label>
              <input v-model="form.password_confirmation" type="password" class="input" placeholder="أعد كتابة كلمة المرور" required />
            </div>
          </div>
          <!-- Plans -->
          <div v-if="plans?.length" class="space-y-2">
            <label class="label">اختر خطتك</label>
            <div class="grid grid-cols-3 gap-3">
              <label v-for="plan in plans" :key="plan.id" :class="['border-2 rounded-xl p-3 cursor-pointer transition-all',form.plan_id==plan.id?'border-indigo-500 bg-indigo-50':'border-gray-200 hover:border-gray-300']">
                <input type="radio" v-model="form.plan_id" :value="plan.id" class="sr-only" />
                <p class="font-semibold text-sm text-gray-900">{{ plan.name }}</p>
                <p class="text-xs text-indigo-600 font-bold mt-1">${{ plan.price_monthly }}/شهر</p>
              </label>
            </div>
          </div>
          <button type="submit" :disabled="form.processing" class="btn-primary w-full py-3">
            <svg v-if="form.processing" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            {{ form.processing ? 'جارٍ الإنشاء...' : 'إنشاء الحساب مجاناً' }}
          </button>
          <p class="text-xs text-gray-400 text-center">بالتسجيل أنت توافق على شروط الخدمة وسياسة الخصوصية</p>
        </form>
        <p class="text-center text-sm text-gray-500 mt-4">لديك حساب؟ <Link :href="route('login')" class="text-indigo-600 font-medium hover:underline">تسجيل الدخول</Link></p>
      </div>
    </div>
  </div>
</template>
<script setup>
import { useForm, Link } from '@inertiajs/vue3';
const props = defineProps({ plans:Array });
const form = useForm({ name:'', email:'', password:'', password_confirmation:'', agency_name:'', plan_id:props.plans?.[0]?.id });
const submit = () => form.post(route('register'), { onFinish:()=>form.reset('password','password_confirmation') });
</script>
