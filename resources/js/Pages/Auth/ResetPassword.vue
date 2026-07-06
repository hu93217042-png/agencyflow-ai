<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center p-4" dir="rtl">
    <div class="w-full max-w-md">
      <div class="text-center mb-8"><h1 class="text-2xl font-bold text-gray-900">إعادة تعيين كلمة المرور</h1></div>
      <div class="card shadow-xl">
        <form @submit.prevent="submit" class="space-y-4">
          <div class="form-group"><label class="label">البريد الإلكتروني</label><input v-model="form.email" type="email" class="input" required /></div>
          <div class="form-group"><label class="label">كلمة المرور الجديدة</label><input v-model="form.password" type="password" class="input" :class="{'border-red-500':form.errors.password}" required /><p v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</p></div>
          <div class="form-group"><label class="label">تأكيد كلمة المرور</label><input v-model="form.password_confirmation" type="password" class="input" required /></div>
          <button type="submit" :disabled="form.processing" class="btn-primary w-full py-3">{{ form.processing?'جارٍ الحفظ...':'حفظ كلمة المرور' }}</button>
        </form>
      </div>
    </div>
  </div>
</template>
<script setup>
import { useForm } from '@inertiajs/vue3';
const props = defineProps({ token:String, email:String });
const form = useForm({ token:props.token, email:props.email, password:'', password_confirmation:'' });
const submit = () => form.post(route('password.store'));
</script>
