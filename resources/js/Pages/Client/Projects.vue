<template>
  <div class="min-h-screen bg-gray-50" dir="rtl">
    <nav class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 bg-indigo-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/></svg></div>
        <span class="font-bold text-gray-900">بوابة العملاء</span>
      </div>
      <div class="flex items-center gap-4">
        <Link :href="route('client.dashboard')" class="text-sm text-gray-600 hover:text-indigo-600">الرئيسية</Link>
        <Link :href="route('client.invoices')" class="text-sm text-gray-600 hover:text-indigo-600">الفواتير</Link>
        <Link :href="route('client.files')" class="text-sm text-gray-600 hover:text-indigo-600">الملفات</Link>
        <Link :href="route('logout')" method="post" as="button" class="btn-secondary btn-sm">خروج</Link>
      </div>
    </nav>
    <div class="max-w-5xl mx-auto px-6 py-8 space-y-6">
      <h1 class="text-2xl font-bold text-gray-900">مشاريعي</h1>
      <div class="space-y-6">
        <div v-for="p in projects" :key="p.id" class="card">
          <div class="flex items-start justify-between mb-4">
            <div>
              <h2 class="text-lg font-bold text-gray-900">{{ p.name }}</h2>
              <p v-if="p.description" class="text-sm text-gray-500 mt-1">{{ p.description }}</p>
            </div>
            <span :class="['badge', p.status==='active'?'badge-blue':p.status==='completed'?'badge-green':'badge-gray']">
              {{ {planning:'تخطيط',active:'نشط',on_hold:'معلق',review:'مراجعة',completed:'مكتمل',cancelled:'ملغى'}[p.status]||p.status }}
            </span>
          </div>
          <!-- Progress -->
          <div class="mb-4">
            <div class="flex justify-between text-sm mb-1"><span class="text-gray-500">التقدم الكلي</span><span class="font-medium">{{ p.progress }}%</span></div>
            <div class="w-full bg-gray-100 rounded-full h-3"><div class="bg-indigo-500 h-3 rounded-full transition-all" :style="`width:${p.progress}%`"></div></div>
          </div>
          <!-- Milestones -->
          <div v-if="p.milestones?.length" class="space-y-2">
            <p class="text-sm font-semibold text-gray-700 mb-2">المراحل</p>
            <div v-for="m in p.milestones" :key="m.id" class="flex items-center gap-3 text-sm">
              <div :class="['w-4 h-4 rounded-full flex-shrink-0 flex items-center justify-center', m.completed_at ? 'bg-green-500' : 'bg-gray-200']">
                <svg v-if="m.completed_at" class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
              </div>
              <span :class="m.completed_at ? 'text-gray-400 line-through' : 'text-gray-700'">{{ m.name }}</span>
              <span v-if="m.due_date" class="text-gray-400 text-xs ms-auto">{{ new Date(m.due_date).toLocaleDateString('ar-SA') }}</span>
            </div>
          </div>
          <!-- Tasks needing approval -->
          <div v-if="p.tasks?.filter(t=>t.needs_approval && !t.approved_at).length" class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
            <p class="text-sm font-semibold text-yellow-800 mb-3">⚠ مهام تحتاج موافقتك</p>
            <div class="space-y-2">
              <div v-for="t in p.tasks.filter(t=>t.needs_approval && !t.approved_at)" :key="t.id" class="flex items-center justify-between bg-white rounded-lg p-2">
                <span class="text-sm text-gray-700">{{ t.title }}</span>
                <div class="flex gap-2">
                  <Link :href="route('client.tasks.approve', t.id)" method="post" :data="{approved:true}" as="button" class="btn-success btn-sm text-xs">✓ موافقة</Link>
                  <Link :href="route('client.tasks.approve', t.id)" method="post" :data="{approved:false}" as="button" class="btn-danger btn-sm text-xs">✗ رفض</Link>
                </div>
              </div>
            </div>
          </div>
          <!-- Dates -->
          <div class="flex gap-6 mt-4 pt-4 border-t border-gray-100 text-xs text-gray-400">
            <span v-if="p.start_date">بداية: {{ new Date(p.start_date).toLocaleDateString('ar-SA') }}</span>
            <span v-if="p.end_date">نهاية: {{ new Date(p.end_date).toLocaleDateString('ar-SA') }}</span>
          </div>
        </div>
        <div v-if="!projects?.length" class="card text-center py-16">
          <div class="text-5xl mb-4">📋</div>
          <h3 class="text-lg font-semibold text-gray-900 mb-2">لا توجد مشاريع بعد</h3>
          <p class="text-gray-500">سيظهر هنا مشاريعك عندما تبدأ العمل معنا</p>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({ projects: Array });
</script>
