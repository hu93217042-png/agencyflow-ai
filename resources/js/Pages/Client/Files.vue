<template>
  <div class="min-h-screen bg-gray-50" dir="rtl">
    <nav class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 bg-indigo-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/></svg></div>
        <span class="font-bold text-gray-900">بوابة العملاء</span>
      </div>
      <div class="flex items-center gap-4">
        <Link :href="route('client.dashboard')" class="text-sm text-gray-600 hover:text-indigo-600">الرئيسية</Link>
        <Link :href="route('client.projects')" class="text-sm text-gray-600 hover:text-indigo-600">المشاريع</Link>
        <Link :href="route('client.invoices')" class="text-sm text-gray-600 hover:text-indigo-600">الفواتير</Link>
        <Link :href="route('logout')" method="post" as="button" class="btn-secondary btn-sm">خروج</Link>
      </div>
    </nav>
    <div class="max-w-4xl mx-auto px-6 py-8 space-y-6">
      <h1 class="text-2xl font-bold text-gray-900">الملفات المشتركة</h1>
      <div v-if="files?.length" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <div v-for="file in files" :key="file.id" class="card hover:shadow-md transition-shadow cursor-pointer group">
          <div class="flex flex-col items-center text-center">
            <div :class="['w-14 h-14 rounded-2xl flex items-center justify-center mb-3', fileColor(file.mime_type)]">
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <p class="text-sm font-medium text-gray-900 truncate w-full">{{ file.name }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ formatSize(file.size) }}</p>
            <p class="text-xs text-gray-300 mt-0.5">{{ new Date(file.created_at).toLocaleDateString('ar-SA') }}</p>
            <a :href="route('files.download', file.id)" class="mt-3 btn-secondary btn-sm w-full opacity-0 group-hover:opacity-100 transition-opacity">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
              تحميل
            </a>
          </div>
        </div>
      </div>
      <div v-else class="card text-center py-20">
        <div class="text-6xl mb-4">📁</div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">لا توجد ملفات مشتركة بعد</h3>
        <p class="text-gray-500">ستظهر هنا الملفات التي يشاركها معك الفريق</p>
      </div>
    </div>
  </div>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({ files: Array });
const fileColor = (mime) => {
  if (!mime) return 'bg-gray-400';
  if (mime.includes('pdf')) return 'bg-red-500';
  if (mime.includes('image')) return 'bg-purple-500';
  if (mime.includes('word') || mime.includes('document')) return 'bg-blue-500';
  if (mime.includes('sheet') || mime.includes('excel')) return 'bg-green-500';
  if (mime.includes('zip') || mime.includes('rar')) return 'bg-yellow-500';
  return 'bg-indigo-500';
};
const formatSize = (bytes) => {
  if (!bytes) return '—';
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
};
</script>
