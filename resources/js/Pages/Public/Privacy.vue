<template>
  <PublicLayout title="سياسة الخصوصية">
    <div class="max-w-3xl mx-auto px-6 py-16" dir="rtl">
      <div class="mb-12">
        <h1 class="text-4xl font-black text-gray-900 mb-4">سياسة الخصوصية</h1>
        <p class="text-gray-500">آخر تحديث: {{ lastUpdated }}</p>
      </div>
      <div class="prose prose-gray max-w-none space-y-8">
        <div v-for="section in sections" :key="section.title" class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
          <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
            <span class="text-2xl">{{ section.icon }}</span>{{ section.title }}
          </h2>
          <div class="space-y-3">
            <p v-for="(para, i) in section.content" :key="i" class="text-gray-600 leading-relaxed text-sm">{{ para }}</p>
          </div>
          <ul v-if="section.list" class="mt-3 space-y-2">
            <li v-for="item in section.list" :key="item" class="flex items-start gap-2 text-sm text-gray-600">
              <svg class="w-4 h-4 text-indigo-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
              {{ item }}
            </li>
          </ul>
        </div>
        <div class="bg-indigo-50 rounded-2xl p-6 text-center">
          <p class="text-gray-700 font-medium mb-3">لديك سؤال حول سياسة الخصوصية؟</p>
          <a href="mailto:privacy@agencyflow.ai" class="btn-primary btn-sm">تواصل مع فريق الخصوصية</a>
        </div>
      </div>
    </div>
  </PublicLayout>
</template>
<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
const lastUpdated = new Date().toLocaleDateString('ar-SA', { year: 'numeric', month: 'long', day: 'numeric' });
const sections = [
  {
    icon: '📋', title: 'مقدمة',
    content: ['نحن في AgencyFlow AI نأخذ خصوصيتك على محمل الجد. توضح هذه السياسة كيفية جمع معلوماتك واستخدامها وحمايتها عند استخدام منصتنا.', 'باستخدامك لمنصة AgencyFlow AI، فإنك توافق على الممارسات المبيّنة في هذه السياسة.'],
  },
  {
    icon: '📊', title: 'المعلومات التي نجمعها',
    content: ['نجمع المعلومات التالية لتقديم خدماتنا بشكل أفضل:'],
    list: ['معلومات الحساب: الاسم، البريد الإلكتروني، اسم الشركة، كلمة المرور المشفرة', 'بيانات الاستخدام: سجلات النشاط، الصفحات التي تزورها، الوقت الذي تقضيه', 'بيانات الأعمال: معلومات العملاء والمشاريع والفواتير التي تُدخلها في المنصة', 'المعلومات التقنية: عنوان IP، نوع المتصفح، نظام التشغيل', 'ملفات تعريف الارتباط (Cookies) لتحسين تجربتك'],
  },
  {
    icon: '🔐', title: 'كيف نستخدم معلوماتك',
    content: ['نستخدم المعلومات المجموعة للأغراض التالية:'],
    list: ['تقديم وتشغيل وتحسين خدمات المنصة', 'إرسال تحديثات مهمة وإشعارات تتعلق بحسابك', 'تحليل الاستخدام لتحسين تجربة المستخدم', 'الرد على طلبات الدعم الفني', 'الامتثال للمتطلبات القانونية'],
  },
  {
    icon: '🛡️', title: 'أمان بياناتك',
    content: ['نتخذ إجراءات أمانية صارمة لحماية بياناتك:'],
    list: ['تشفير SSL/TLS لجميع البيانات المنقولة', 'تشفير كلمات المرور باستخدام bcrypt', 'نسخ احتياطية يومية مشفرة', 'خوادم مستضافة على AWS في مراطق موثوقة', 'مراجعات أمنية دورية واختبارات اختراق'],
  },
  {
    icon: '🚫', title: 'لا نبيع بياناتك أبداً',
    content: ['نحن لا نبيع أو نؤجر أو نشارك معلوماتك الشخصية مع أطراف ثالثة لأغراض تجارية. بياناتك ملكك وحدك.', 'قد نشارك معلومات مع مزودي الخدمات الضروريين لتشغيل المنصة (مثل Stripe للمدفوعات، AWS للاستضافة) وفق اتفاقيات سرية صارمة.'],
  },
  {
    icon: '⏱️', title: 'الاحتفاظ بالبيانات',
    content: ['نحتفظ ببياناتك طوال مدة اشتراكك النشط. عند إلغاء الاشتراك، يتم حذف بياناتك خلال 90 يوماً.', 'بعض البيانات قد يُحتفظ بها لفترة أطول لأغراض قانونية أو محاسبية وفق المتطلبات التنظيمية.'],
  },
  {
    icon: '✅', title: 'حقوقك',
    content: ['لديك الحق في:'],
    list: ['طلب نسخة من بياناتك الشخصية في أي وقت', 'تصحيح أي معلومات غير دقيقة', 'طلب حذف بياناتك (الحق في النسيان)', 'الاعتراض على معالجة معينة لبياناتك', 'تصدير بياناتك بصيغة قابلة للقراءة'],
  },
  {
    icon: '🍪', title: 'ملفات تعريف الارتباط',
    content: ['نستخدم ملفات تعريف ارتباط أساسية لتشغيل المنصة، وملفات تحليلية لفهم كيفية استخدامك للمنصة. يمكنك تعطيل ملفات الارتباط غير الضرورية من إعدادات متصفحك.'],
  },
];
</script>
