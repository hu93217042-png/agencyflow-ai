<template>
  <div class="min-h-screen bg-gray-50 flex" :dir="dir">
    <!-- Sidebar -->
    <aside :class="['fixed inset-y-0 z-50 flex flex-col bg-white border-e border-gray-200 transition-all duration-300', sidebarOpen ? 'w-64' : 'w-16', 'lg:relative lg:translate-x-0']">
      <!-- Logo -->
      <div class="flex items-center gap-3 px-4 py-5 border-b border-gray-100">
        <div class="w-8 h-8 bg-indigo-600 rounded-xl flex items-center justify-center flex-shrink-0">
          <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z"/></svg>
        </div>
        <span v-if="sidebarOpen" class="text-lg font-bold text-indigo-600 whitespace-nowrap">AgencyFlow AI</span>
      </div>
      <!-- Nav Links -->
      <nav class="flex-1 overflow-y-auto p-3 space-y-1">
        <Link v-for="item in navItems" :key="item.name" :href="item.href"
           :class="['flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 cursor-pointer',
                    isActive(item.href) ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900']">
          <span class="text-lg flex-shrink-0">{{ item.emoji }}</span>
          <span v-if="sidebarOpen" class="whitespace-nowrap overflow-hidden">{{ item.label }}</span>
        </Link>
      </nav>
      <!-- User -->
      <div class="p-3 border-t border-gray-100">
        <div class="flex items-center gap-3 px-2 py-2 rounded-xl hover:bg-gray-50 cursor-pointer">
          <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0 text-indigo-700 font-bold text-sm">{{ userInitials }}</div>
          <div v-if="sidebarOpen" class="flex-1 min-w-0">
            <p class="text-sm font-medium text-gray-900 truncate">{{ $page.props.auth.user?.name }}</p>
            <p class="text-xs text-gray-400 truncate">{{ $page.props.auth.roles?.[0] }}</p>
          </div>
        </div>
        <Link :href="route('logout')" method="post" as="button" class="mt-2 w-full flex items-center gap-3 px-2 py-2 rounded-xl text-sm text-gray-500 hover:bg-red-50 hover:text-red-600 transition-colors">
          <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
          <span v-if="sidebarOpen">تسجيل الخروج</span>
        </Link>
      </div>
    </aside>
    <!-- Main -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
      <!-- Topbar -->
      <header class="bg-white border-b border-gray-200 px-4 py-3 flex items-center gap-4">
        <button @click="sidebarOpen=!sidebarOpen" class="p-2 rounded-lg hover:bg-gray-100">
          <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div class="flex-1">
          <slot name="header"><h1 class="text-lg font-semibold text-gray-900">{{ title }}</h1></slot>
        </div>
        <!-- Notifications -->
        <div class="relative">
          <button @click="notifOpen=!notifOpen" class="relative p-2 rounded-lg hover:bg-gray-100">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            <span v-if="$page.props.unread_count > 0" class="absolute top-1 end-1 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">{{ $page.props.unread_count }}</span>
          </button>
          <div v-if="notifOpen" class="absolute end-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden">
            <div class="p-4 border-b border-gray-100 flex items-center justify-between">
              <span class="font-semibold text-gray-900">الإشعارات</span>
              <Link :href="route('notifications.read-all')" method="post" as="button" class="text-xs text-indigo-600 hover:underline">قراءة الكل</Link>
            </div>
            <div class="max-h-80 overflow-y-auto divide-y divide-gray-50">
              <div v-for="n in $page.props.notifications" :key="n.id" class="p-4 hover:bg-gray-50">
                <p class="text-sm font-medium text-gray-900">{{ n.data?.title }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ n.created_at }}</p>
              </div>
              <div v-if="!$page.props.notifications?.length" class="p-8 text-center text-gray-400 text-sm">لا توجد إشعارات</div>
            </div>
          </div>
        </div>
        <!-- Agency badge -->
        <div class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-indigo-50 rounded-xl">
          <div class="w-2 h-2 bg-indigo-500 rounded-full"></div>
          <span class="text-xs font-medium text-indigo-700">{{ $page.props.agency?.name }}</span>
        </div>
      </header>
      <!-- Flash Messages -->
      <div v-if="$page.props.flash?.success || $page.props.flash?.error" class="px-6 pt-4">
        <div v-if="$page.props.flash.success" class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm">
          <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
          {{ $page.props.flash.success }}
        </div>
        <div v-if="$page.props.flash.error" class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
          <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
          {{ $page.props.flash.error }}
        </div>
      </div>
      <!-- Content -->
      <main class="flex-1 overflow-y-auto p-6">
        <slot />
      </main>
    </div>
    <!-- Overlay -->
    <div v-if="notifOpen" @click="notifOpen=false" class="fixed inset-0 z-40"></div>
  </div>
</template>
<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
const props = defineProps({ title: String });
const page = usePage();
const sidebarOpen = ref(true);
const notifOpen = ref(false);
const dir = computed(() => 'rtl');
const userInitials = computed(() => {
  const name = page.props.auth?.user?.name || '';
  return name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase();
});
const isActive = (href) => page.url?.startsWith(href) || window.location.pathname.startsWith(href);
const navItems = computed(() => {
  const roles = page.props.auth?.roles || [];
  const base = [
    { name:'dashboard', href:'/dashboard', label:'لوحة التحكم', emoji:'🏠' },
    { name:'clients', href:'/clients', label:'العملاء (CRM)', emoji:'👥' },
    { name:'projects', href:'/projects', label:'المشاريع', emoji:'📋' },
    { name:'tasks', href:'/tasks', label:'المهام', emoji:'✅' },
    { name:'time', href:'/time', label:'تتبع الوقت', emoji:'⏱' },
    { name:'invoices', href:'/invoices', label:'الفواتير', emoji:'💰' },
    { name:'meetings', href:'/meetings', label:'الاجتماعات', emoji:'📅' },
    { name:'files', href:'/files', label:'مركز الملفات', emoji:'📁' },
    { name:'ai', href:'/ai', label:'مساعد الذكاء الاصطناعي', emoji:'🤖' },
    { name:'team', href:'/team', label:'الفريق', emoji:'👤' },
    { name:'reports', href:'/reports', label:'التقارير', emoji:'📊' },
    { name:'chat', href:'/chat', label:'المحادثات', emoji:'💬' },
    { name:'support', href:'/support', label:'الدعم الفني', emoji:'🎫' },
    { name:'audit', href:'/audit', label:'سجل العمليات', emoji:'🔍' },
  ];
  return base;
});
</script>
