<template>
  <div class="min-h-screen bg-white" dir="rtl">
    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="/" class="flex items-center gap-3">
          <div class="w-8 h-8 bg-indigo-600 rounded-xl flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/></svg>
          </div>
          <span class="text-lg font-black text-gray-900">AgencyFlow <span class="text-indigo-600">AI</span></span>
        </a>
        <div class="hidden md:flex items-center gap-6 text-sm">
          <a href="/#features" class="text-gray-600 hover:text-indigo-600 transition-colors">المميزات</a>
          <a href="/#pricing" class="text-gray-600 hover:text-indigo-600 transition-colors">الأسعار</a>
          <a href="/about" class="text-gray-600 hover:text-indigo-600 transition-colors">من نحن</a>
        </div>
        <div class="flex items-center gap-3">
          <Link :href="route('login')" class="text-sm font-medium text-gray-700 hover:text-indigo-600">تسجيل الدخول</Link>
          <Link :href="route('register')" class="btn-primary btn-sm">ابدأ مجاناً</Link>
        </div>
      </div>
    </nav>

    <!-- Content -->
    <slot />

    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-12 mt-16">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8">
          <div class="col-span-2 md:col-span-1">
            <div class="flex items-center gap-3 mb-4">
              <div class="w-8 h-8 bg-indigo-600 rounded-xl flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/></svg></div>
              <span class="font-black">AgencyFlow AI</span>
            </div>
            <p class="text-slate-400 text-sm">منصة SaaS لإدارة الوكالات بالذكاء الاصطناعي</p>
          </div>
          <div>
            <h4 class="font-semibold mb-3 text-sm">المنتج</h4>
            <ul class="space-y-2 text-sm text-slate-400">
              <li><a href="/#features" class="hover:text-white">المميزات</a></li>
              <li><a href="/#pricing" class="hover:text-white">الأسعار</a></li>
              <li><a href="/register" class="hover:text-white">تسجيل مجاني</a></li>
            </ul>
          </div>
          <div>
            <h4 class="font-semibold mb-3 text-sm">الشركة</h4>
            <ul class="space-y-2 text-sm text-slate-400">
              <li><a href="/about" class="hover:text-white">من نحن</a></li>
            </ul>
          </div>
          <div>
            <h4 class="font-semibold mb-3 text-sm">قانوني</h4>
            <ul class="space-y-2 text-sm text-slate-400">
              <li><a href="/privacy" class="hover:text-white">سياسة الخصوصية</a></li>
              <li><a href="/terms" class="hover:text-white">الشروط والأحكام</a></li>
            </ul>
          </div>
        </div>
        <div class="border-t border-slate-700 pt-6 text-center text-slate-400 text-sm">
          © {{ new Date().getFullYear() }} AgencyFlow AI · جميع الحقوق محفوظة
        </div>
      </div>
    </footer>
  </div>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({ title: String });
</script>
