<template>
  <PublicLayout title="من نحن">
    <div>
      <!-- Hero -->
      <section class="bg-gradient-to-br from-indigo-900 to-purple-900 text-white py-24">
        <div class="max-w-4xl mx-auto px-6 text-center">
          <span class="inline-block bg-white/10 text-white/80 text-sm px-4 py-1.5 rounded-full mb-6">من نحن</span>
          <h1 class="text-4xl md:text-5xl font-black mb-6 leading-tight">نبني مستقبل إدارة الوكالات<br>بالذكاء الاصطناعي</h1>
          <p class="text-xl text-indigo-200 max-w-2xl mx-auto leading-relaxed">AgencyFlow AI هي منصة SaaS متكاملة تمكّن وكالات التسويق والتصميم والبرمجة من إدارة أعمالها بكفاءة استثنائية.</p>
        </div>
      </section>

      <!-- Mission & Vision -->
      <section class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
              <span class="text-sm font-semibold text-indigo-600 uppercase tracking-wider">مهمتنا</span>
              <h2 class="text-3xl font-black text-gray-900 mt-2 mb-4">تمكين الوكالات من الوصول إلى مستوى أعلى</h2>
              <p class="text-gray-600 leading-relaxed mb-4">نؤمن أن كل وكالة، بغض النظر عن حجمها، تستحق أدوات احترافية تساعدها على إدارة مشاريعها وعملائها وفريقها بكفاءة.</p>
              <p class="text-gray-600 leading-relaxed">من خلال دمج الذكاء الاصطناعي مع إدارة المشاريع التقليدية، نوفر منصة تضاعف إنتاجية الفريق وتحسّن تجربة العملاء.</p>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div v-for="v in values" :key="v.title" class="p-6 bg-gray-50 rounded-2xl">
                <div class="text-3xl mb-3">{{ v.icon }}</div>
                <h3 class="font-bold text-gray-900 mb-1">{{ v.title }}</h3>
                <p class="text-sm text-gray-500">{{ v.desc }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Stats -->
      <section class="py-16 bg-indigo-600">
        <div class="max-w-4xl mx-auto px-6">
          <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center text-white">
            <div v-for="s in stats" :key="s.label">
              <div class="text-4xl font-black mb-2">{{ s.value }}</div>
              <div class="text-indigo-200 text-sm">{{ s.label }}</div>
            </div>
          </div>
        </div>
      </section>

      <!-- Team -->
      <section class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
          <div class="text-center mb-12">
            <span class="text-sm font-semibold text-indigo-600 uppercase tracking-wider">الفريق</span>
            <h2 class="text-3xl font-black text-gray-900 mt-2">الفريق المؤسس</h2>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div v-for="m in team" :key="m.name" class="bg-white rounded-2xl p-6 text-center shadow-sm border border-gray-100">
              <div :class="['w-20 h-20 rounded-full flex items-center justify-center text-3xl font-black text-white mx-auto mb-4', m.color]">{{ m.name.charAt(0) }}</div>
              <h3 class="font-bold text-gray-900">{{ m.name }}</h3>
              <p class="text-indigo-600 text-sm font-medium mt-1">{{ m.role }}</p>
              <p class="text-gray-500 text-sm mt-3 leading-relaxed">{{ m.bio }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section class="py-20 bg-white text-center">
        <div class="max-w-2xl mx-auto px-6">
          <h2 class="text-3xl font-black text-gray-900 mb-4">جاهز للانضمام إلينا؟</h2>
          <p class="text-gray-500 mb-8">ابدأ تجربتك المجانية اليوم وانضم إلى آلاف الوكالات التي تثق بـ AgencyFlow AI</p>
          <div class="flex gap-4 justify-center">
            <a href="/register" class="btn-primary btn-lg">ابدأ مجاناً</a>
            <a href="/contact" class="btn-secondary btn-lg">تواصل معنا</a>
          </div>
        </div>
      </section>
    </div>
  </PublicLayout>
</template>
<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';

const values = [
  { icon: '🚀', title: 'الابتكار', desc: 'دائماً نبحث عن طرق أفضل لخدمة عملائنا' },
  { icon: '🤝', title: 'الشراكة', desc: 'نؤمن بنجاحك هو نجاحنا' },
  { icon: '🔒', title: 'الأمان', desc: 'بياناتك محمية بأعلى معايير الأمان' },
  { icon: '⚡', title: 'السرعة', desc: 'نطور المنصة باستمرار لتحسين تجربتك' },
];

const stats = [
  { value: '5,000+', label: 'وكالة مسجلة' },
  { value: '50K+', label: 'مشروع منجز' },
  { value: '98%', label: 'معدل الرضا' },
  { value: '24/7', label: 'دعم فني' },
];

const team = [
  { name: 'أحمد الرشيدي', role: 'المؤسس والرئيس التنفيذي', color: 'bg-indigo-600', bio: 'خبرة 12 عاماً في تطوير البرمجيات وإدارة الوكالات الرقمية' },
  { name: 'سارة الزهراني', role: 'مديرة المنتج', color: 'bg-purple-600', bio: 'متخصصة في تجربة المستخدم وبناء منتجات SaaS على مدى 8 سنوات' },
  { name: 'محمد التميمي', role: 'المدير التقني', color: 'bg-teal-600', bio: 'مهندس برمجيات متقدم متخصص في الذكاء الاصطناعي والبنية التحتية' },
];
</script>
