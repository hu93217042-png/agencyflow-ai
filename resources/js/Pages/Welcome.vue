<template>
  <div class="min-h-screen bg-white text-gray-900" dir="rtl">
    <!-- Navbar -->
    <nav :class="['fixed top-0 inset-x-0 z-50 transition-all duration-300', scrolled ? 'bg-white/95 backdrop-blur shadow-sm border-b border-gray-100' : 'bg-transparent']">
      <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z"/></svg>
          </div>
          <span :class="['text-xl font-black', scrolled ? 'text-gray-900' : 'text-white']">AgencyFlow <span class="text-indigo-400">AI</span></span>
        </div>
        <div class="hidden md:flex items-center gap-8">
          <a v-for="link in navLinks" :key="link.href" :href="link.href" :class="['text-sm font-medium transition-colors', scrolled ? 'text-gray-600 hover:text-indigo-600' : 'text-white/80 hover:text-white']">{{ link.label }}</a>
        </div>
        <div class="flex items-center gap-3">
          <Link :href="route('login')" :class="['text-sm font-medium transition-colors', scrolled ? 'text-gray-700 hover:text-indigo-600' : 'text-white/90 hover:text-white']">تسجيل الدخول</Link>
          <Link :href="route('register')" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-600/25">ابدأ مجاناً</Link>
        </div>
      </div>
    </nav>

    <!-- Hero -->
    <section class="relative min-h-screen bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-900 flex items-center overflow-hidden">
      <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl"></div>
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-blue-500/10 rounded-full blur-2xl"></div>
      </div>
      <div class="relative max-w-7xl mx-auto px-6 pt-32 pb-20 text-center text-white w-full">
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur border border-white/20 rounded-full px-5 py-2 text-sm mb-8">
          <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
          مدعوم بأحدث نماذج الذكاء الاصطناعي · Google Gemini
        </div>
        <h1 class="text-5xl md:text-7xl font-black leading-tight mb-6 tracking-tight">
          منصة إدارة الوكالات<br>
          <span class="bg-gradient-to-r from-yellow-300 via-orange-300 to-pink-300 bg-clip-text text-transparent">المدعومة بالذكاء الاصطناعي</span>
        </h1>
        <p class="text-xl md:text-2xl text-indigo-200 max-w-3xl mx-auto mb-12 leading-relaxed">
          أدر عملاءك، مشاريعك، مهامك، وفواتيرك من مكان واحد مع مساعد ذكاء اصطناعي يرافقك في كل خطوة.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-20">
          <Link :href="route('register')" class="group bg-white text-indigo-700 px-8 py-4 rounded-2xl text-lg font-bold hover:bg-yellow-300 hover:text-indigo-800 transition-all duration-300 shadow-2xl shadow-white/20 flex items-center gap-3">
            ابدأ تجربتك المجانية
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/></svg>
          </Link>
          <a href="#features" class="border border-white/30 text-white px-8 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition-colors">اكتشف المميزات</a>
        </div>
        <!-- Stats Row -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-3xl mx-auto">
          <div v-for="s in heroStats" :key="s.label" class="text-center">
            <div class="text-3xl font-black text-white">{{ s.value }}</div>
            <div class="text-sm text-indigo-300 mt-1">{{ s.label }}</div>
          </div>
        </div>
      </div>
      <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/50 animate-bounce">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </div>
    </section>

    <!-- Features -->
    <section id="features" class="py-24 bg-gray-50">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <span class="inline-block bg-indigo-100 text-indigo-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">المميزات</span>
          <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">كل ما تحتاجه لإدارة وكالتك</h2>
          <p class="text-xl text-gray-500 max-w-2xl mx-auto">منصة شاملة تجمع كل أدواتك في مكان واحد مع ذكاء اصطناعي متكامل</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div v-for="f in features" :key="f.title" class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
            <div :class="['w-14 h-14 rounded-2xl flex items-center justify-center mb-6 text-2xl', f.bg]">{{ f.icon }}</div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">{{ f.title }}</h3>
            <p class="text-gray-500 leading-relaxed mb-5">{{ f.desc }}</p>
            <ul class="space-y-2">
              <li v-for="item in f.items" :key="item" class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ item }}
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
          <span class="inline-block bg-green-100 text-green-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">الأسعار</span>
          <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">أسعار شفافة وبسيطة</h2>
          <p class="text-xl text-gray-500 max-w-2xl mx-auto mb-8">ابدأ مجاناً ثم اختر الخطة التي تناسب حجم وكالتك</p>
          <div class="flex items-center justify-center gap-4">
            <span :class="['text-sm font-medium', !yearlyBilling ? 'text-gray-900' : 'text-gray-400']">شهري</span>
            <button @click="yearlyBilling=!yearlyBilling" :class="['relative w-12 h-6 rounded-full transition-colors duration-300', yearlyBilling ? 'bg-indigo-600' : 'bg-gray-200']">
              <span :class="['absolute top-0.5 w-5 h-5 rounded-full bg-white shadow transition-transform duration-300', yearlyBilling ? 'translate-x-6' : 'translate-x-0.5']"></span>
            </button>
            <span :class="['text-sm font-medium', yearlyBilling ? 'text-gray-900' : 'text-gray-400']">سنوي <span class="text-green-600 font-bold">(وفر 20%)</span></span>
          </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
          <div v-for="plan in plans" :key="plan.name" :class="['rounded-3xl p-8 border-2 relative', plan.popular ? 'border-indigo-500 bg-indigo-600 text-white shadow-2xl shadow-indigo-600/30 scale-105' : 'border-gray-100 bg-white']">
            <div v-if="plan.popular" class="absolute -top-4 left-1/2 -translate-x-1/2 bg-gradient-to-r from-yellow-400 to-orange-400 text-white text-sm font-bold px-6 py-1.5 rounded-full whitespace-nowrap">⭐ الأكثر شيوعاً</div>
            <h3 :class="['text-xl font-bold mb-2', plan.popular ? 'text-white' : 'text-gray-900']">{{ plan.name }}</h3>
            <p :class="['text-sm mb-6', plan.popular ? 'text-indigo-200' : 'text-gray-500']">{{ plan.desc }}</p>
            <div class="mb-8">
              <span :class="['text-5xl font-black', plan.popular ? 'text-white' : 'text-gray-900']">${{ yearlyBilling ? plan.priceYearly : plan.price }}</span>
              <span :class="['text-sm', plan.popular ? 'text-indigo-200' : 'text-gray-400']">/شهر</span>
              <div v-if="yearlyBilling && plan.price > 0" :class="['text-xs mt-1', plan.popular ? 'text-indigo-200' : 'text-green-600']">يُدفع سنوياً · تبدأ التوفير من اليوم</div>
            </div>
            <ul class="space-y-3 mb-8">
              <li v-for="item in plan.features" :key="item" class="flex items-center gap-3 text-sm">
                <svg :class="['w-5 h-5 flex-shrink-0', plan.popular ? 'text-yellow-300' : 'text-green-500']" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <span :class="plan.popular ? 'text-indigo-100' : 'text-gray-600'">{{ item }}</span>
              </li>
            </ul>
            <Link :href="route('register')" :class="['block text-center py-3.5 rounded-xl font-bold transition-all', plan.popular ? 'bg-white text-indigo-600 hover:bg-yellow-300 hover:text-indigo-800' : 'bg-indigo-600 text-white hover:bg-indigo-700']">{{ plan.cta }}</Link>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="py-24 bg-gray-50">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <span class="inline-block bg-purple-100 text-purple-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">آراء العملاء</span>
          <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">ماذا يقول عملاؤنا</h2>
          <p class="text-xl text-gray-500">آلاف الوكالات تثق بـ AgencyFlow AI</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div v-for="t in testimonials" :key="t.name" class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
            <div class="flex gap-1 mb-4">
              <svg v-for="i in 5" :key="i" class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </div>
            <p class="text-gray-600 leading-relaxed mb-6 text-sm">"{{ t.text }}"</p>
            <div class="flex items-center gap-3">
              <div :class="['w-11 h-11 rounded-full flex items-center justify-center text-white font-bold text-lg', t.color]">{{ t.name.charAt(0) }}</div>
              <div>
                <p class="font-semibold text-gray-900 text-sm">{{ t.name }}</p>
                <p class="text-xs text-gray-400">{{ t.role }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="py-24 bg-white">
      <div class="max-w-3xl mx-auto px-6">
        <div class="text-center mb-16">
          <span class="inline-block bg-orange-100 text-orange-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">الأسئلة الشائعة</span>
          <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">أسئلة وأجوبة</h2>
        </div>
        <div class="space-y-3">
          <div v-for="(q, i) in faqs" :key="i" class="border border-gray-100 rounded-2xl overflow-hidden">
            <button @click="openFaq = openFaq===i ? null : i" class="w-full flex items-center justify-between px-6 py-5 text-right hover:bg-gray-50 transition-colors">
              <span class="font-semibold text-gray-900 text-sm">{{ q.q }}</span>
              <svg :class="['w-5 h-5 text-gray-400 transition-transform flex-shrink-0 ms-4', openFaq===i ? 'rotate-180' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div v-show="openFaq===i" class="px-6 pb-5 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-4">{{ q.a }}</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-24 bg-gray-50">
      <div class="max-w-3xl mx-auto px-6">
        <div class="text-center mb-12">
          <span class="inline-block bg-teal-100 text-teal-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">تواصل معنا</span>
          <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">هل لديك سؤال؟</h2>
          <p class="text-xl text-gray-500">فريقنا مستعد للمساعدة في أي وقت</p>
        </div>
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
          <div v-if="contactSent" class="text-center py-8">
            <div class="text-5xl mb-4">✅</div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">تم إرسال رسالتك!</h3>
            <p class="text-gray-500">سنرد عليك خلال 24 ساعة عمل</p>
            <button @click="contactSent=false" class="btn-secondary mt-4">إرسال رسالة أخرى</button>
          </div>
          <div v-else class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div class="form-group"><label class="label">الاسم *</label><input v-model="contact.name" type="text" class="input" placeholder="اسمك الكامل" /></div>
              <div class="form-group"><label class="label">البريد الإلكتروني *</label><input v-model="contact.email" type="email" class="input" placeholder="your@email.com" /></div>
            </div>
            <div class="form-group"><label class="label">الموضوع</label><input v-model="contact.subject" type="text" class="input" placeholder="ما موضوع رسالتك؟" /></div>
            <div class="form-group"><label class="label">الرسالة *</label><textarea v-model="contact.message" rows="5" class="input" placeholder="اكتب رسالتك هنا..."></textarea></div>
            <button @click="sendContact" :disabled="sending || !contact.name || !contact.email || !contact.message" class="btn-primary w-full py-3.5 text-base disabled:opacity-50">
              {{ sending ? 'جارٍ الإرسال...' : 'إرسال الرسالة' }}
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Banner -->
    <section class="py-24 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-center">
      <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-black mb-6">ابدأ مجاناً اليوم</h2>
        <p class="text-xl text-indigo-200 mb-10 max-w-2xl mx-auto">انضم إلى آلاف الوكالات التي تدير أعمالها بذكاء أكبر. لا بطاقة ائتمانية مطلوبة.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
          <Link :href="route('register')" class="bg-white text-indigo-600 px-10 py-4 rounded-2xl text-lg font-bold hover:bg-yellow-300 hover:text-indigo-800 transition-colors shadow-2xl">ابدأ تجربتك المجانية</Link>
          <Link :href="route('login')" class="border-2 border-white/30 text-white px-10 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition-colors">تسجيل الدخول</Link>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-16">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-12">
          <div class="col-span-2 md:col-span-1">
            <div class="flex items-center gap-3 mb-4">
              <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/></svg></div>
              <span class="font-black text-lg">AgencyFlow AI</span>
            </div>
            <p class="text-slate-400 text-sm leading-relaxed">منصة SaaS لإدارة الوكالات مدعومة بالذكاء الاصطناعي</p>
          </div>
          <div v-for="col in footerLinks" :key="col.title">
            <h4 class="font-semibold mb-4 text-sm">{{ col.title }}</h4>
            <ul class="space-y-2">
              <li v-for="l in col.links" :key="l.label"><a :href="l.href" class="text-slate-400 hover:text-white transition-colors text-sm">{{ l.label }}</a></li>
            </ul>
          </div>
        </div>
        <div class="border-t border-slate-700 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
          <p class="text-slate-400 text-sm">© {{ new Date().getFullYear() }} AgencyFlow AI. جميع الحقوق محفوظة.</p>
          <div class="flex items-center gap-2 text-slate-400 text-sm">
            <span>صُنع بـ</span><span class="text-red-400">❤</span><span>للوكالات العربية</span>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

const scrolled = ref(false);
const yearlyBilling = ref(false);
const openFaq = ref(null);
const sending = ref(false);
const contactSent = ref(false);
const contact = ref({ name: '', email: '', subject: '', message: '' });

const handleScroll = () => { scrolled.value = window.scrollY > 50; };
onMounted(() => window.addEventListener('scroll', handleScroll));
onUnmounted(() => window.removeEventListener('scroll', handleScroll));

const sendContact = async () => {
  sending.value = true;
  await new Promise(r => setTimeout(r, 1500));
  sending.value = false;
  contactSent.value = true;
  contact.value = { name: '', email: '', subject: '', message: '' };
};

const navLinks = [
  { href: '#features', label: 'المميزات' },
  { href: '#pricing', label: 'الأسعار' },
  { href: '#testimonials', label: 'آراء العملاء' },
  { href: '#faq', label: 'الأسئلة الشائعة' },
  { href: '#contact', label: 'تواصل معنا' },
];

const heroStats = [
  { value: '5,000+', label: 'وكالة مسجلة' },
  { value: '98%', label: 'رضا العملاء' },
  { value: '2M+', label: 'مهمة منجزة' },
  { value: '$50M+', label: 'فواتير مُدارة' },
];

const features = [
  { icon: '👥', title: 'CRM متكامل للعملاء', bg: 'bg-blue-100', desc: 'إدارة كاملة لعلاقات عملائك من الاستفسار الأول حتى إغلاق الصفقة', items: ['إدارة مراحل المبيعات', 'سجل نشاط شامل', 'جهات اتصال متعددة', 'بوابة عملاء مستقلة'] },
  { icon: '📋', title: 'إدارة المشاريع', bg: 'bg-indigo-100', desc: 'لوحات Kanban متقدمة مع تتبع التقدم والمراحل والمعالم', items: ['Kanban Board متعدد الأعمدة', 'تتبع التقدم والنسب', 'المراحل والمعالم', 'تعاون الفريق'] },
  { icon: '🤖', title: 'ذكاء اصطناعي Gemini', bg: 'bg-purple-100', desc: 'مساعد ذكاء اصطناعي متكامل يساعدك في كل جزء من عملك', items: ['توليد مهام تلقائياً', 'تلخيص الاجتماعات', 'كتابة العروض والعقود', 'مساعد دردشة ذكي'] },
  { icon: '💰', title: 'الفواتير والمدفوعات', bg: 'bg-green-100', desc: 'نظام فواتير احترافي مع تتبع المدفوعات والتقارير المالية', items: ['فواتير PDF احترافية', 'تتبع الدفعات', 'تقارير إيرادات شهرية', 'تنبيهات الاستحقاق'] },
  { icon: '⏱', title: 'تتبع الوقت', bg: 'bg-orange-100', desc: 'مؤقت مدمج لتتبع ساعات العمل وربطها بالمشاريع والمهام', items: ['مؤقت مدمج في المتصفح', 'إدخال يدوي للوقت', 'تقارير ساعات العمل', 'ربط بالمشاريع والمهام'] },
  { icon: '📊', title: 'تقارير وإحصائيات', bg: 'bg-teal-100', desc: 'لوحة تحكم شاملة برسوم بيانية وإحصائيات حية عن أداء وكالتك', items: ['إيرادات شهرية وسنوية', 'تقارير إنتاجية الفريق', 'مؤشرات أداء العملاء', 'تقارير قابلة للتصدير'] },
];

const plans = [
  { name: 'مجاني', desc: 'مثالي لبدء العمل', price: 0, priceYearly: 0, cta: 'ابدأ مجاناً', popular: false, features: ['3 مستخدمين', '5 عملاء', '10 مشاريع', '50 طلب AI/شهر', '2 GB تخزين', 'فواتير أساسية'] },
  { name: 'Pro', desc: 'للوكالات المتنامية', price: 49, priceYearly: 39, cta: 'ابدأ تجربة 14 يوم', popular: true, features: ['10 مستخدمين', 'عملاء غير محدودين', 'مشاريع غير محدودة', '500 طلب AI/شهر', '50 GB تخزين', 'فواتير متقدمة', 'تقارير مفصلة', 'بوابة عملاء', 'دعم أولوي'] },
  { name: 'Agency', desc: 'للوكالات الكبيرة', price: 99, priceYearly: 79, cta: 'تواصل معنا', popular: false, features: ['مستخدمون غير محدودين', 'كل مميزات Pro', 'طلبات AI غير محدودة', '500 GB تخزين', 'API access', 'White labeling', 'Custom domain', 'مدير حساب مخصص'] },
];

const testimonials = [
  { name: 'محمد الأحمدي', role: 'مدير وكالة تسويق رقمي', color: 'bg-indigo-500', text: 'AgencyFlow AI غيّرت طريقة عملنا بالكامل. الآن كل شيء منظم في مكان واحد والفريق أكثر إنتاجية. نوصي بها بشدة.' },
  { name: 'سارة الزهراني', role: 'مؤسسة وكالة إبداعية', color: 'bg-purple-500', text: 'المساعد الذكي رائع جداً! يساعدني في كتابة العروض في دقائق. الفواتير الاحترافية أضافت مصداقية كبيرة لعملي.' },
  { name: 'عمر التميمي', role: 'مطور مستقل', color: 'bg-teal-500', text: 'أفضل منصة لإدارة المشاريع مع العملاء. بوابة العملاء المستقلة تعطي انطباعاً احترافياً جداً. ممتازة!' },
];

const faqs = [
  { q: 'هل يمكنني تجربة المنصة مجاناً؟', a: 'نعم! الخطة المجانية متاحة دائماً وتتيح لك استخدام المنصة بالكامل مع بعض القيود. يمكنك أيضاً البدء بتجربة مجانية 14 يوم من خطة Pro بدون بطاقة ائتمانية.' },
  { q: 'هل بياناتي آمنة؟', a: 'بالطبع. نستخدم تشفير SSL من طرف إلى طرف لجميع البيانات، وخوادمنا مستضافة على AWS في مناطق آمنة. لن نشارك بياناتك أبداً مع أي طرف ثالث.' },
  { q: 'كيف يعمل الذكاء الاصطناعي في المنصة؟', a: 'نستخدم نموذج Google Gemini مدمجاً في المنصة. يمكنه مساعدتك في توليد مهام المشروع، تلخيص الاجتماعات، كتابة العروض والعقود، والرد على أسئلتك.' },
  { q: 'هل تدعم المنصة اللغة العربية؟', a: 'نعم! المنصة مبنية أساساً للوكالات العربية، وتدعم اللغة العربية بشكل كامل مع RTL، وتدعم العملات العربية كالريال والدرهم والدينار.' },
  { q: 'هل يمكنني إلغاء الاشتراك في أي وقت؟', a: 'نعم، يمكنك إلغاء اشتراكك في أي وقت دون أي التزامات. ستحتفظ بوصولك حتى نهاية فترة الاشتراك الحالية.' },
  { q: 'هل يوجد تطبيق جوال؟', a: 'المنصة متجاوبة بالكامل مع جميع الأجهزة. نعمل حالياً على تطبيقات iOS وAndroid سيتم إطلاقها قريباً.' },
];

const footerLinks = [
  { title: 'المنتج', links: [{ href: '#features', label: 'المميزات' }, { href: '#pricing', label: 'الأسعار' }, { href: '/register', label: 'تسجيل مجاني' }] },
  { title: 'الشركة', links: [{ href: '#', label: 'عن الشركة' }, { href: '#contact', label: 'تواصل معنا' }, { href: '#', label: 'المدونة' }] },
  { title: 'قانوني', links: [{ href: '#', label: 'سياسة الخصوصية' }, { href: '#', label: 'شروط الاستخدام' }] },
];
</script>
