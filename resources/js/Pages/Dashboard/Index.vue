<template>
  <AppLayout title="لوحة التحكم">
    <div class="space-y-6">
      <!-- Stats Grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <StatCard label="إجمالي العملاء" :value="stats.total_clients" icon="users" color="bg-blue-500" />
        <StatCard label="المشاريع النشطة" :value="stats.active_projects" icon="briefcase" color="bg-indigo-500" />
        <StatCard label="المهام المعلقة" :value="stats.pending_tasks" icon="check" color="bg-yellow-500" />
        <StatCard label="إيرادات هذا العام" :value="formatMoney(stats.revenue_ytd)" icon="currency" color="bg-green-500" />
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <StatCard label="الفواتير المعلقة" :value="formatMoney(stats.pending_invoices)" icon="document" color="bg-orange-500" />
        <StatCard label="فواتير متأخرة" :value="stats.overdue_invoices" icon="exclamation" color="bg-red-500" />
        <StatCard label="ساعات هذا الشهر" :value="stats.total_hours_month+'h'" icon="clock" color="bg-purple-500" />
        <StatCard label="أعضاء الفريق" :value="stats.team_members" icon="team" color="bg-teal-500" />
      </div>
      <!-- Revenue Chart + Recent Projects -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 card">
          <h3 class="font-semibold text-gray-900 mb-4">الإيرادات الشهرية ({{ new Date().getFullYear() }})</h3>
          <div class="h-64 flex items-end gap-2">
            <div v-for="m in stats.revenue_chart" :key="m.month" class="flex-1 flex flex-col items-center gap-1">
              <span class="text-xs text-gray-400">{{ formatMoney(m.total, true) }}</span>
              <div class="w-full bg-indigo-100 rounded-t-lg transition-all duration-500 hover:bg-indigo-500 group cursor-pointer" :style="`height:${maxRevenue>0?(m.total/maxRevenue)*200:4}px;min-height:4px`" :title="monthNames[m.month-1]+': '+formatMoney(m.total)"></div>
              <span class="text-xs text-gray-500">{{ monthNames[m.month-1]?.slice(0,3) }}</span>
            </div>
          </div>
        </div>
        <div class="card">
          <h3 class="font-semibold text-gray-900 mb-4">آخر المشاريع</h3>
          <div class="space-y-3">
            <div v-for="p in stats.recent_projects" :key="p.id" class="flex items-center gap-3">
              <div class="flex-1 min-w-0">
                <Link :href="`/projects/${p.id}`" class="text-sm font-medium text-gray-900 hover:text-indigo-600 truncate block">{{ p.name }}</Link>
                <div class="flex items-center gap-2 mt-1">
                  <div class="flex-1 bg-gray-100 rounded-full h-1.5"><div class="bg-indigo-500 h-1.5 rounded-full" :style="`width:${p.progress}%`"></div></div>
                  <span class="text-xs text-gray-400 flex-shrink-0">{{ p.progress }}%</span>
                </div>
              </div>
              <span :class="statusBadge(p.status)" class="badge text-xs flex-shrink-0">{{ statusLabel(p.status) }}</span>
            </div>
          </div>
        </div>
      </div>
      <!-- Upcoming Tasks + Recent Invoices -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900">مهام هذا الأسبوع</h3>
            <Link href="/tasks" class="text-sm text-indigo-600 hover:underline">عرض الكل</Link>
          </div>
          <div class="space-y-3">
            <div v-for="t in stats.upcoming_tasks" :key="t.id" class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
              <div :class="priorityColor(t.priority)" class="w-2 h-2 rounded-full flex-shrink-0"></div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ t.title }}</p>
                <p class="text-xs text-gray-400">{{ t.due_date }}</p>
              </div>
              <div v-if="t.assignee" class="w-7 h-7 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700 flex-shrink-0">{{ t.assignee?.name?.charAt(0) }}</div>
            </div>
            <p v-if="!stats.upcoming_tasks?.length" class="text-sm text-gray-400 text-center py-4">لا توجد مهام قادمة</p>
          </div>
        </div>
        <div class="card">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900">آخر الفواتير</h3>
            <Link href="/invoices" class="text-sm text-indigo-600 hover:underline">عرض الكل</Link>
          </div>
          <div class="space-y-3">
            <div v-for="inv in stats.recent_invoices" :key="inv.id" class="flex items-center gap-3">
              <div class="flex-1 min-w-0">
                <Link :href="`/invoices/${inv.id}`" class="text-sm font-medium text-gray-900 hover:text-indigo-600">{{ inv.invoice_number }}</Link>
                <p class="text-xs text-gray-400 truncate">{{ inv.client?.company_name }}</p>
              </div>
              <div class="text-right flex-shrink-0">
                <p class="text-sm font-semibold text-gray-900">{{ formatMoney(inv.total) }}</p>
                <span :class="invoiceBadge(inv.status)" class="badge text-xs">{{ invoiceLabel(inv.status) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import StatCard from '@/Components/UI/StatCard.vue';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ stats: Object });
const monthNames = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
const maxRevenue = computed(() => Math.max(...(props.stats.revenue_chart?.map(m=>m.total)||[1])));
const formatMoney = (v, short=false) => {
  if (short && v>=1000) return (v/1000).toFixed(1)+'k';
  return new Intl.NumberFormat('ar-SA',{minimumFractionDigits:0,maximumFractionDigits:0}).format(v||0);
};
const statusBadge = (s) => ({planning:'badge-gray',active:'badge-blue',on_hold:'badge-yellow',review:'badge-purple',completed:'badge-green',cancelled:'badge-red'}[s]||'badge-gray');
const statusLabel = (s) => ({planning:'تخطيط',active:'نشط',on_hold:'معلق',review:'مراجعة',completed:'مكتمل',cancelled:'ملغى'}[s]||s);
const priorityColor = (p) => ({low:'bg-gray-400',medium:'bg-blue-500',high:'bg-orange-500',critical:'bg-red-600'}[p]||'bg-gray-400');
const invoiceBadge = (s) => ({draft:'badge-gray',sent:'badge-blue',paid:'badge-green',partially_paid:'badge-yellow',overdue:'badge-red',cancelled:'badge-gray'}[s]||'badge-gray');
const invoiceLabel = (s) => ({draft:'مسودة',sent:'مُرسلة',paid:'مدفوعة',partially_paid:'جزئي',overdue:'متأخرة',cancelled:'ملغاة'}[s]||s);
</script>
