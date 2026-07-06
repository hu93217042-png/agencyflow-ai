<template>
  <PublicLayout title="الشروط والأحكام">
    <div class="max-w-3xl mx-auto px-6 py-16" dir="rtl">
      <div class="mb-12">
        <h1 class="text-4xl font-black text-gray-900 mb-4">الشروط والأحكام</h1>
        <p class="text-gray-500">آخر تحديث: {{ lastUpdated }}</p>
        <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-xl text-sm text-yellow-800">
          يرجى قراءة هذه الشروط بعناية قبل استخدام منصة AgencyFlow AI. باستخدامك للمنصة، فإنك توافق على الالتزام بهذه الشروط.
        </div>
      </div>
      <div class="space-y-6">
        <div v-for="section in sections" :key="section.title" class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
          <h2 class="text-xl font-bold text-gray-900 mb-4">{{ section.number }}. {{ section.title }}</h2>
          <div class="space-y-3">
            <p v-for="(para, i) in section.content" :key="i" class="text-gray-600 leading-relaxed text-sm">{{ para }}</p>
          </div>
          <ul v-if="section.list" class="mt-3 space-y-2">
            <li v-for="item in section.list" :key="item" class="flex items-start gap-2 text-sm text-gray-600">
              <span class="text-indigo-500 font-bold mt-0.5 flex-shrink-0">•</span>{{ item }}
            </li>
          </ul>
        </div>
        <div class="bg-gray-50 rounded-2xl p-6 text-center">
          <p class="text-gray-700 font-medium mb-1">هل لديك سؤال حول الشروط؟</p>
          <p class="text-gray-500 text-sm mb-4">نحن هنا للمساعدة</p>
          <a href="mailto:legal@agencyflow.ai" class="btn-primary btn-sm">تواصل مع الفريق القانوني</a>
        </div>
      </div>
    </div>
  </PublicLayout>
</template>
<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
const lastUpdated = new Date().toLocaleDateString('ar-SA', { year: 'numeric', month: 'long', day: 'numeric' });
const sections = [
  { number: 1, title: 'قبول الشروط', content: ['باستخدامك لمنصة AgencyFlow AI ("المنصة")، فإنك توافق على الالتزام بهذه الشروط والأحكام. إذا كنت لا توافق على أي من هذه الشروط، فلا تستخدم المنصة.', 'نحتفظ بحق تعديل هذه الشروط في أي وقت، وسنعلمك بالتغييرات الجوهرية عبر البريد الإلكتروني.'] },
  { number: 2, title: 'وصف الخدمة', content: ['AgencyFlow AI هي منصة SaaS لإدارة وكالات التسويق والتصميم والبرمجة، تشمل:'], list: ['إدارة العملاء (CRM)', 'إدارة المشاريع والمهام', 'نظام الفواتير والمدفوعات', 'تتبع الوقت', 'مساعد الذكاء الاصطناعي', 'تقارير وتحليلات متقدمة'] },
  { number: 3, title: 'حسابات المستخدمين', content: ['أنت مسؤول عن الحفاظ على سرية بيانات حسابك وكلمة مرورك.', 'يجب أن تكون عمرك لا يقل عن 18 عاماً لاستخدام المنصة.', 'أنت مسؤول عن جميع الأنشطة التي تحدث ضمن حسابك.', 'يجب إخطارنا فوراً في حال الاشتباه بأي استخدام غير مصرح لحسابك.'] },
  { number: 4, title: 'الاشتراك والدفع', content: ['تُقدّم المنصة خطط اشتراك شهرية وسنوية. يتم الدفع مسبقاً في بداية كل دورة فوترة.', 'الأسعار قابلة للتغيير مع إشعار مسبق لا يقل عن 30 يوماً.'], list: ['جميع المدفوعات مؤمنة عبر Stripe', 'لا يتم استرداد المدفوعات عن الفترات المستخدمة', 'يمكن الإلغاء في أي وقت مع الاستمرار حتى نهاية الفترة المدفوعة', 'الضرائب المطبقة تضاف وفق موقعك الجغرافي'] },
  { number: 5, title: 'الاستخدام المقبول', content: ['توافق على استخدام المنصة فقط لأغراض مشروعة وقانونية. يُحظر:'], list: ['استخدام المنصة لأغراض غير قانونية', 'انتهاك حقوق الملكية الفكرية للآخرين', 'رفع محتوى ضار أو مسيء', 'محاولة الوصول غير المصرح به لأنظمة المنصة', 'بيع أو إعادة بيع خدمات المنصة دون إذن'] },
  { number: 6, title: 'الملكية الفكرية', content: ['المنصة وجميع محتوياتها وميزاتها وأكواد البرمجة هي ملك خالص لـ AgencyFlow AI.', 'البيانات التي تُدخلها في المنصة تبقى ملكك أنت. نمنحك رخصة لاستخدام المنصة، لكننا لا نملك بياناتك.'] },
  { number: 7, title: 'إخلاء المسؤولية', content: ['نسعى لتوفير خدمة مستمرة وموثوقة، لكننا لا نضمن توافر المنصة بنسبة 100% في جميع الأوقات.', 'لن نكون مسؤولين عن أي خسائر غير مباشرة أو تبعية ناتجة عن استخدام المنصة.'] },
  { number: 8, title: 'إنهاء الخدمة', content: ['يمكنك إلغاء اشتراكك في أي وقت من إعدادات حسابك.', 'نحتفظ بحق إيقاف الحساب في حال انتهاك هذه الشروط، مع إشعار مسبق حين الإمكان.', 'عند الإنهاء، يمكنك تصدير بياناتك خلال 30 يوماً.'] },
  { number: 9, title: 'القانون المطبق', content: ['تخضع هذه الشروط لقوانين المملكة العربية السعودية. أي نزاعات تُحل بالتفاوض الودي أولاً، ثم التحكيم وفق الأنظمة المعمول بها.'] },
];
</script>
