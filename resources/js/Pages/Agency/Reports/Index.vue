<template>
  <AppLayout title="التقارير والإحصائيات">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="page-title">التقارير والإحصائيات</h1>
          <p class="page-subtitle">تحليل شامل لأداء وكالتك</p>
        </div>
        <div class="flex gap-3">
          <select v-model="period" @change="loadData" class="input w-auto text-sm">
            <option value="this_month">هذا الشهر</option>
            <option value="last_month">الشهر الماضي</option>
            <option value="this_quarter">هذا الربع</option>
            <option value="this_year">هذا العام</option>
            <option value="last_year">العام الماضي</option>
            <option value="custom">مخصص</option>
          </select>
          <div v-if="period==='custom'" class="flex gap-2">
            <input v-model="dateFrom" type="date" class="input text-sm" />
            <input v-model="dateTo" type="date" class="input text-sm" />
          </div>
          <button @click="exportReport" class="btn-secondary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            تصدير
          </button>
        </div>
      </div>

      <!-- KPI Cards -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div v-for="kpi in kpis" :key="kpi.label" class="card">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-sm text-gray-500">{{ kpi.label }}</p>
              <p class="text-2xl font-bold text-gray-900 mt-1">{{ kpi.value }}</p>
              <div v-if="kpi.change !== null" :class="['flex items-center gap-1 text-xs mt-2', kpi.change >= 0 ? 'text-green-600' : 'text-red-500']">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                  <path v-if="kpi.change >= 0" fill-rule="evenodd" d="M3.293 9.707a1 1 0 010-1.414l6-6a1 1 0 011.414 0l6 6a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L4.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                  <path v-else fill-rule="evenodd" d="M16.707 10.293a1 1 0 010 1.414l-6 6a1 1 0 01-1.414 0l-6-6a1 1 0 111.414-1.414L9 14.586V3a1 1 0 012 0v11.586l4.293-4.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                {{ Math.abs(kpi.change) }}% مقارنة بالفترة السابقة
              </div>
            </div>
            <div :class="['w-12 h-12 rounded-xl flex items-center justify-center text-2xl', kpi.bg]">{{ kpi.icon }}</div>
          </div>
        </div>
      </div>

      <!-- Revenue Chart + Top Clients -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Bar Chart -->
        <div class="lg:col-span-2 card">
          <div class="flex items-center justify-between mb-6">
            <h3 class="font-semibold text-gray-900">الإيرادات الشهرية</h3>
            <div class="flex gap-3 text-xs">
              <span class="flex items-center gap-1"><span class="w-3 h-3 bg-indigo-500 rounded"></span>هذا العام</span>
              <span class="flex items-center gap-1"><span class="w-3 h-3 bg-indigo-200 rounded"></span>العام الماضي</span>
            </div>
          </div>
          <div class="h-64 flex items-end gap-2 pb-6 border-b border-gray-100 relative">
            <!-- Y axis labels -->
            <div class="absolute inset-y-0 right-0 flex flex-col justify-between text-xs text-gray-400 pb-6">
              <span>{{ formatK(maxRev) }}</span>
              <span>{{ formatK(maxRev*0.75) }}</span>
              <span>{{ formatK(maxRev*0.5) }}</span>
              <span>{{ formatK(maxRev*0.25) }}</span>
              <span>0</span>
            </div>
            <div class="flex-1 flex items-end gap-1.5 h-full me-8">
              <div v-for="(m, i) in revenueData" :key="i" class="flex-1 flex items-end gap-0.5">
                <div class="flex-1 bg-indigo-500 rounded-t hover:bg-indigo-600 transition-colors cursor-pointer group relative"
                     :style="`height:${maxRev>0?(m.current/maxRev)*220:2}px;min-height:2px`">
                  <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">
                    {{ formatMoney(m.current) }}
                  </div>
                </div>
                <div class="flex-1 bg-indigo-200 rounded-t hover:bg-indigo-300 transition-colors"
                     :style="`height:${maxRev>0?(m.prev/maxRev)*220:2}px;min-height:2px`"></div>
              </div>
            </div>
          </div>
          <div class="flex justify-around mt-2">
            <span v-for="m in monthNames" :key="m" class="text-xs text-gray-400">{{ m.slice(0,3) }}</span>
          </div>
        </div>

        <!-- Top Clients -->
        <div class="card">
          <h3 class="font-semibold text-gray-900 mb-4">أفضل العملاء</h3>
          <div class="space-y-4">
            <div v-for="(c, i) in topClients" :key="i" class="flex items-center gap-3">
              <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold text-white flex-shrink-0', ['bg-yellow-500','bg-gray-400','bg-amber-600','bg-indigo-500','bg-teal-500'][i]]">{{ i+1 }}</div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ c.name }}</p>
                <div class="w-full bg-gray-100 rounded-full h-1.5 mt-1">
                  <div class="bg-indigo-500 h-1.5 rounded-full" :style="`width:${maxClientRev>0?(c.revenue/maxClientRev)*100:0}%`"></div>
                </div>
              </div>
              <span class="text-sm font-semibold text-gray-900 flex-shrink-0">{{ formatMoney(c.revenue) }}</span>
            </div>
            <p v-if="!topClients.length" class="text-sm text-gray-400 text-center py-4">لا توجد بيانات</p>
          </div>
        </div>
      </div>

      <!-- Projects + Team Performance -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Project Status Pie -->
        <div class="card">
          <h3 class="font-semibold text-gray-900 mb-4">حالة المشاريع</h3>
          <div class="space-y-3">
            <div v-for="s in projectStatus" :key="s.label" class="flex items-center gap-3">
              <div :class="['w-3 h-3 rounded-full flex-shrink-0', s.color]"></div>
              <div class="flex-1">
                <div class="flex justify-between text-sm mb-1">
                  <span class="text-gray-700">{{ s.label }}</span>
                  <span class="font-medium text-gray-900">{{ s.count }} ({{ s.pct }}%)</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                  <div :class="['h-2 rounded-full transition-all', s.color]" :style="`width:${s.pct}%`"></div>
                </div>
              </div>
            </div>
          </div>
          <!-- Summary -->
          <div class="grid grid-cols-3 gap-3 mt-6 pt-4 border-t border-gray-100">
            <div class="text-center">
              <div class="text-xl font-bold text-gray-900">{{ totalProjects }}</div>
              <div class="text-xs text-gray-400">إجمالي</div>
            </div>
            <div class="text-center">
              <div class="text-xl font-bold text-green-600">{{ completedProjects }}</div>
              <div class="text-xs text-gray-400">مكتملة</div>
            </div>
            <div class="text-center">
              <div class="text-xl font-bold text-blue-600">{{ activeProjects }}</div>
              <div class="text-xs text-gray-400">نشطة</div>
            </div>
          </div>
        </div>

        <!-- Team Performance -->
        <div class="card">
          <h3 class="font-semibold text-gray-900 mb-4">أداء الفريق</h3>
          <div class="space-y-4">
            <div v-for="m in teamPerformance" :key="m.name" class="p-3 bg-gray-50 rounded-xl">
              <div class="flex items-center gap-3 mb-2">
                <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-sm font-bold text-indigo-700 flex-shrink-0">{{ m.name.charAt(0) }}</div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-medium text-gray-900">{{ m.name }}</p>
                  <p class="text-xs text-gray-400">{{ m.role }}</p>
                </div>
                <span class="text-xs font-semibold text-indigo-600">{{ m.tasks_done }} مهمة</span>
              </div>
              <div class="grid grid-cols-3 gap-2 text-center text-xs">
                <div class="bg-white rounded-lg p-1.5">
                  <div class="font-semibold text-gray-900">{{ m.hours }}h</div>
                  <div class="text-gray-400">ساعات</div>
                </div>
                <div class="bg-white rounded-lg p-1.5">
                  <div class="font-semibold text-green-600">{{ m.on_time }}%</div>
                  <div class="text-gray-400">في الوقت</div>
                </div>
                <div class="bg-white rounded-lg p-1.5">
                  <div class="font-semibold text-gray-900">${{ m.cost }}</div>
                  <div class="text-gray-400">تكلفة</div>
                </div>
              </div>
            </div>
            <p v-if="!teamPerformance.length" class="text-sm text-gray-400 text-center py-4">لا توجد بيانات</p>
          </div>
        </div>
      </div>

      <!-- Invoice Stats + Task Completion -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="card">
          <h3 class="font-semibold text-gray-900 mb-4">ملخص الفواتير</h3>
          <div class="space-y-3">
            <div v-for="s in invoiceStats" :key="s.label" class="flex items-center justify-between p-3 rounded-xl" :class="s.bg">
              <span :class="['text-sm font-medium', s.text]">{{ s.label }}</span>
              <span :class="['text-lg font-bold', s.text]">{{ formatMoney(s.amount) }}</span>
            </div>
          </div>
        </div>
        <div class="lg:col-span-2 card">
          <h3 class="font-semibold text-gray-900 mb-4">إحصائيات المهام</h3>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div v-for="s in taskStats" :key="s.label" class="text-center p-4 rounded-xl" :class="s.bg">
              <div :class="['text-3xl font-black', s.color]">{{ s.value }}</div>
              <div class="text-xs text-gray-500 mt-1">{{ s.label }}</div>
            </div>
          </div>
          <!-- Priority breakdown -->
          <h4 class="text-sm font-semibold text-gray-700 mb-3">توزيع حسب الأولوية</h4>
          <div class="space-y-2">
            <div v-for="p in taskPriority" :key="p.label" class="flex items-center gap-3">
              <span class="text-xs text-gray-500 w-16">{{ p.label }}</span>
              <div class="flex-1 bg-gray-100 rounded-full h-3">
                <div :class="['h-3 rounded-full', p.color]" :style="`width:${totalTasksByPriority>0?(p.count/totalTasksByPriority)*100:0}%`"></div>
              </div>
              <span class="text-xs font-medium text-gray-700 w-8 text-left">{{ p.count }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="card">
        <h3 class="font-semibold text-gray-900 mb-4">النشاط الأخير</h3>
        <div class="space-y-3">
          <div v-for="a in recentActivity" :key="a.id" class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
            <div :class="['w-10 h-10 rounded-xl flex items-center justify-center text-lg flex-shrink-0', a.bg]">{{ a.icon }}</div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-900">{{ a.title }}</p>
              <p class="text-xs text-gray-400">{{ a.user }} · {{ a.time }}</p>
            </div>
            <span :class="['badge text-xs', a.badge]">{{ a.type }}</span>
          </div>
          <p v-if="!recentActivity.length" class="text-sm text-gray-400 text-center py-8">لا يوجد نشاط</p>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
  revenue: Object, projects: Object, tasks: Object,
  team: Array, clients: Array, invoices: Object, activity: Array,
});

const period = ref('this_month');
const dateFrom = ref('');
const dateTo = ref('');

const monthNames = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];

// Build revenue chart from props
const revenueData = computed(() => {
  const chart = props.revenue?.chart || [];
  return monthNames.map((_, i) => {
    const found = chart.find(c => c.month === i + 1);
    return { current: found?.current || 0, prev: found?.prev || 0 };
  });
});

const maxRev = computed(() => Math.max(...revenueData.value.flatMap(m => [m.current, m.prev]), 1));
const topClients = computed(() => (props.clients || []).slice(0, 5));
const maxClientRev = computed(() => Math.max(...topClients.value.map(c => c.revenue), 1));

const kpis = computed(() => [
  { label: 'إجمالي الإيرادات', value: formatMoney(props.revenue?.total || 0), change: props.revenue?.change || 0, icon: '💰', bg: 'bg-green-50' },
  { label: 'مشاريع نشطة', value: props.projects?.active || 0, change: null, icon: '📋', bg: 'bg-blue-50' },
  { label: 'مهام مكتملة', value: props.tasks?.completed || 0, change: null, icon: '✅', bg: 'bg-indigo-50' },
  { label: 'معدل الإنجاز', value: (props.tasks?.completion_rate || 0) + '%', change: null, icon: '📊', bg: 'bg-purple-50' },
]);

const totalProjects = computed(() => props.projects?.total || 0);
const completedProjects = computed(() => props.projects?.completed || 0);
const activeProjects = computed(() => props.projects?.active || 0);

const projectStatus = computed(() => {
  const total = totalProjects.value || 1;
  return [
    { label: 'نشط', count: props.projects?.active || 0, pct: Math.round((props.projects?.active || 0) / total * 100), color: 'bg-blue-500' },
    { label: 'مكتمل', count: props.projects?.completed || 0, pct: Math.round((props.projects?.completed || 0) / total * 100), color: 'bg-green-500' },
    { label: 'معلق', count: props.projects?.on_hold || 0, pct: Math.round((props.projects?.on_hold || 0) / total * 100), color: 'bg-yellow-500' },
    { label: 'تخطيط', count: props.projects?.planning || 0, pct: Math.round((props.projects?.planning || 0) / total * 100), color: 'bg-gray-400' },
  ];
});

const teamPerformance = computed(() => props.team || []);
const recentActivity = computed(() => props.activity || []);

const taskStats = computed(() => [
  { label: 'إجمالي المهام', value: props.tasks?.total || 0, bg: 'bg-gray-50', color: 'text-gray-900' },
  { label: 'مكتملة', value: props.tasks?.completed || 0, bg: 'bg-green-50', color: 'text-green-600' },
  { label: 'قيد العمل', value: props.tasks?.in_progress || 0, bg: 'bg-blue-50', color: 'text-blue-600' },
  { label: 'متأخرة', value: props.tasks?.overdue || 0, bg: 'bg-red-50', color: 'text-red-600' },
]);

const taskPriority = computed(() => [
  { label: 'حرجة', count: props.tasks?.critical || 0, color: 'bg-red-500' },
  { label: 'عالية', count: props.tasks?.high || 0, color: 'bg-orange-500' },
  { label: 'متوسطة', count: props.tasks?.medium || 0, color: 'bg-blue-500' },
  { label: 'منخفضة', count: props.tasks?.low || 0, color: 'bg-gray-400' },
]);

const totalTasksByPriority = computed(() => taskPriority.value.reduce((s, p) => s + p.count, 0));

const invoiceStats = computed(() => [
  { label: 'إجمالي الفواتير', amount: props.invoices?.total || 0, bg: 'bg-gray-50', text: 'text-gray-900' },
  { label: 'مدفوعة', amount: props.invoices?.paid || 0, bg: 'bg-green-50', text: 'text-green-700' },
  { label: 'معلقة', amount: props.invoices?.pending || 0, bg: 'bg-yellow-50', text: 'text-yellow-700' },
  { label: 'متأخرة', amount: props.invoices?.overdue || 0, bg: 'bg-red-50', text: 'text-red-700' },
]);

const formatMoney = (v) => new Intl.NumberFormat('ar-SA', { style: 'currency', currency: 'SAR', maximumFractionDigits: 0 }).format(v || 0);
const formatK = (v) => v >= 1000 ? (v / 1000).toFixed(0) + 'k' : v.toFixed(0);
const loadData = () => router.get(route('reports.index'), { period: period.value, from: dateFrom.value, to: dateTo.value }, { preserveState: true });
const exportReport = () => window.open(route('reports.export', { period: period.value }), '_blank');
</script>
