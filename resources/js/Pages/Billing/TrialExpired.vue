<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center" dir="rtl">
    <div class="bg-white rounded-2xl shadow-xl p-10 max-w-md w-full text-center">
      <div class="text-6xl mb-6">{{ info.icon }}</div>
      <h1 class="text-2xl font-bold text-gray-900 mb-3">{{ info.title }}</h1>
      <p class="text-gray-500 mb-8">{{ info.message }}</p>
      <a href="/login" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700">العودة لتسجيل الدخول</a>
    </div>
  </div>
</template>
<script setup>
const all = { Suspended:{icon:'⚠️',title:'الحساب موقوف',message:'تواصل مع الدعم.'}, TrialExpired:{icon:'⏰',title:'انتهت التجربة',message:'اشترك للاستمرار.'}, Cancelled:{icon:'❌',title:'تم إلغاء الاشتراك',message:'يمكنك إعادة الاشتراك.'}, Success:{icon:'✅',title:'تم الاشتراك!',message:'ابدأ الآن.'}, Cancel:{icon:'↩️',title:'إلغاء الدفع',message:'يمكنك المحاولة مجدداً.'} };
const info = all['TrialExpired'];
</script>
