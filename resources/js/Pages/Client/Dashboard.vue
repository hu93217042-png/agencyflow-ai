<template>
  <div class="min-h-screen bg-gray-50" dir="rtl">
    <!-- Topbar -->
    <nav class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 bg-indigo-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/></svg></div>
        <span class="font-bold text-gray-900">بوابة العملاء</span>
      </div>
      <div class="flex items-center gap-4">
        <span class="text-sm text-gray-600">{{ $page.props.auth.user?.name }}</span>
        <Link :href="route('logout')" method="post" as="button" class="btn-secondary btn-sm">خروج</Link>
      </div>
    </nav>
    <div class="max-w-6xl mx-auto px-6 py-8 space-y-6">
      <h1 class="text-2xl font-bold text-gray-900">مرحباً، {{ client.company_name }}</h1>
      <!-- Stats -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="card text-center"><div class="text-2xl font-bold text-indigo-600">{{ projects.length }}</div><div class="text-sm text-gray-500 mt-1">المشاريع</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-yellow-600">{{ pendingApprovals.length }}</div><div class="text-sm text-gray-500 mt-1">تحتاج موافقة</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-green-600">{{ invoices.filter(i=>i.status==='paid').length }}</div><div class="text-sm text-gray-500 mt-1">فواتير مدفوعة</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-red-600">{{ invoices.filter(i=>i.status==='overdue').length }}</div><div class="text-sm text-gray-500 mt-1">فواتير متأخرة</div></div>
      </div>
      <!-- Projects -->
      <div class="card">
        <h2 class="font-semibold text-gray-900 mb-4">مشاريعي</h2>
        <div class="space-y-4">
          <div v-for="p in projects" :key="p.id" class="p-4 bg-gray-50 rounded-xl">
            <div class="flex items-center justify-between mb-2">
              <h3 class="font-medium text-gray-900">{{ p.name }}</h3>
              <span :class="['badge badge-blue']">نشط</span>
            </div>
            <div class="flex items-center gap-2">
              <div class="flex-1 bg-gray-200 rounded-full h-2"><div class="bg-indigo-500 h-2 rounded-full" :style="`width:${p.progress||0}%`"></div></div>
              <span class="text-xs text-gray-500">{{ p.progress||0 }}%</span>
            </div>
          </div>
          <p v-if="!projects.length" class="text-center text-gray-400 py-4">لا توجد مشاريع نشطة</p>
        </div>
      </div>
      <!-- Pending Approvals -->
      <div v-if="pendingApprovals.length" class="card">
        <h2 class="font-semibold text-gray-900 mb-4">تحتاج موافقتك ({{ pendingApprovals.length }})</h2>
        <div class="space-y-3">
          <div v-for="t in pendingApprovals" :key="t.id" class="flex items-center justify-between p-3 bg-yellow-50 border border-yellow-200 rounded-xl">
            <span class="text-sm font-medium text-gray-900">{{ t.title }}</span>
            <div class="flex gap-2">
              <Link :href="route('client.tasks.approve',t.id)" method="post" :data="{approved:true}" as="button" class="btn-success btn-sm">✓ موافقة</Link>
              <Link :href="route('client.tasks.approve',t.id)" method="post" :data="{approved:false}" as="button" class="btn-danger btn-sm">✗ رفض</Link>
            </div>
          </div>
        </div>
      </div>
      <!-- Invoices -->
      <div class="card">
        <div class="flex items-center justify-between mb-4">
          <h2 class="font-semibold text-gray-900">آخر الفواتير</h2>
          <Link :href="route('client.invoices')" class="text-sm text-indigo-600 hover:underline">عرض الكل</Link>
        </div>
        <div class="space-y-3">
          <div v-for="inv in invoices" :key="inv.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
            <div><p class="font-mono text-sm font-medium text-gray-900">{{ inv.invoice_number }}</p><p class="text-xs text-gray-400">{{ new Date(inv.issue_date).toLocaleDateString('ar') }}</p></div>
            <div class="text-right">
              <p class="font-semibold text-gray-900">{{ Number(inv.total).toLocaleString() }} {{ inv.currency }}</p>
              <span :class="['badge text-xs',inv.status==='paid'?'badge-green':inv.status==='overdue'?'badge-red':'badge-blue']">{{ {draft:'مسودة',sent:'مُرسلة',paid:'مدفوعة',overdue:'متأخرة'}[inv.status]||inv.status }}</span>
            </div>
          </div>
          <p v-if="!invoices.length" class="text-center text-gray-400 py-4">لا توجد فواتير</p>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({ client:Object, projects:Array, invoices:Array, pendingApprovals:Array });
</script>
