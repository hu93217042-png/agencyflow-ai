<template>
  <AppLayout title="سجل العمليات">
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">سجل العمليات (Audit Log)</h1><p class="page-subtitle">تتبع كامل لجميع العمليات في النظام</p></div>
        <button @click="exportLogs" class="btn-secondary btn-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          تصدير
        </button>
      </div>

      <!-- Filters -->
      <div class="card p-4 flex flex-wrap gap-3">
        <div class="relative flex-1 min-w-48">
          <svg class="absolute start-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input v-model="search" @input="doFilter" type="text" class="input ps-9" placeholder="بحث في السجل..." />
        </div>
        <select v-model="filterUser" @change="doFilter" class="input w-auto">
          <option value="">جميع المستخدمين</option>
          <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
        </select>
        <select v-model="filterAction" @change="doFilter" class="input w-auto">
          <option value="">جميع العمليات</option>
          <option value="created">إنشاء</option><option value="updated">تعديل</option>
          <option value="deleted">حذف</option><option value="login">تسجيل دخول</option>
          <option value="logout">تسجيل خروج</option><option value="exported">تصدير</option>
        </select>
        <select v-model="filterModel" @change="doFilter" class="input w-auto">
          <option value="">جميع السجلات</option>
          <option value="Project">مشروع</option><option value="Client">عميل</option>
          <option value="Invoice">فاتورة</option><option value="Task">مهمة</option>
          <option value="User">مستخدم</option>
        </select>
        <input v-model="dateFrom" @change="doFilter" type="date" class="input w-auto" />
        <input v-model="dateTo" @change="doFilter" type="date" class="input w-auto" />
      </div>

      <!-- Logs Table -->
      <div class="card p-0 overflow-hidden">
        <div class="table-wrapper">
          <table class="table">
            <thead>
              <tr>
                <th>العملية</th><th>المستخدم</th><th>النوع</th><th>السجل</th>
                <th>التفاصيل</th><th>عنوان IP</th><th>التاريخ والوقت</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="log in logs.data" :key="log.id" class="hover:bg-gray-50">
                <td>
                  <span :class="actionBadge(log.action)" class="badge">{{ actionLabel(log.action) }}</span>
                </td>
                <td>
                  <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700">{{ log.user?.name?.charAt(0) || '?' }}</div>
                    <div>
                      <p class="text-sm font-medium text-gray-900">{{ log.user?.name || 'نظام' }}</p>
                      <p class="text-xs text-gray-400">{{ log.user?.email }}</p>
                    </div>
                  </div>
                </td>
                <td><span class="text-sm text-gray-600">{{ modelLabel(log.model_type) }}</span></td>
                <td>
                  <span v-if="log.model_id" class="text-sm text-indigo-600 font-mono">#{{ log.model_id }}</span>
                  <p v-if="log.model_name" class="text-xs text-gray-500 mt-0.5 truncate max-w-xs">{{ log.model_name }}</p>
                </td>
                <td>
                  <button v-if="log.changes" @click="showChanges(log)" class="text-xs text-indigo-600 hover:underline">عرض التغييرات</button>
                  <span v-else class="text-xs text-gray-400">—</span>
                </td>
                <td class="font-mono text-xs text-gray-400">{{ log.ip_address }}</td>
                <td class="text-xs text-gray-500">{{ new Date(log.created_at).toLocaleString('ar-SA') }}</td>
              </tr>
              <tr v-if="!logs.data?.length"><td colspan="7" class="text-center text-gray-400 py-12">لا توجد سجلات</td></tr>
            </tbody>
          </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-50">
          <Pagination :links="logs.links" :from="logs.from" :to="logs.to" :total="logs.total" />
        </div>
      </div>
    </div>

    <!-- Changes Modal -->
    <Modal :show="!!selectedLog" @close="selectedLog=null" title="تفاصيل التغييرات">
      <div v-if="selectedLog" class="space-y-4">
        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl text-sm">
          <span :class="actionBadge(selectedLog.action)" class="badge">{{ actionLabel(selectedLog.action) }}</span>
          <span class="font-medium text-gray-900">{{ selectedLog.user?.name }}</span>
          <span class="text-gray-400">·</span>
          <span class="text-gray-500">{{ new Date(selectedLog.created_at).toLocaleString('ar-SA') }}</span>
        </div>
        <div v-if="selectedLog.changes" class="space-y-2">
          <div v-for="(change, field) in parsedChanges" :key="field" class="p-3 bg-gray-50 rounded-xl">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">{{ field }}</p>
            <div class="grid grid-cols-2 gap-3">
              <div class="p-2 bg-red-50 rounded-lg">
                <p class="text-xs text-red-500 mb-1">قبل</p>
                <p class="text-sm text-red-700 font-mono">{{ formatValue(change.old) }}</p>
              </div>
              <div class="p-2 bg-green-50 rounded-lg">
                <p class="text-xs text-green-500 mb-1">بعد</p>
                <p class="text-sm text-green-700 font-mono">{{ formatValue(change.new) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Modal>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/UI/Modal.vue';
import Pagination from '@/Components/UI/Pagination.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({ logs: Object, users: Array });
const search = ref('');
const filterUser = ref('');
const filterAction = ref('');
const filterModel = ref('');
const dateFrom = ref('');
const dateTo = ref('');
const selectedLog = ref(null);

const parsedChanges = computed(() => {
  if (!selectedLog.value?.changes) return {};
  try { return JSON.parse(selectedLog.value.changes); } catch { return {}; }
});

const actionBadge = (a) => ({ created: 'badge-green', updated: 'badge-blue', deleted: 'badge-red', login: 'badge-purple', logout: 'badge-gray', exported: 'badge-yellow' }[a] || 'badge-gray');
const actionLabel = (a) => ({ created: 'إنشاء', updated: 'تعديل', deleted: 'حذف', login: 'دخول', logout: 'خروج', exported: 'تصدير', viewed: 'عرض' }[a] || a);
const modelLabel = (m) => ({ Project: 'مشروع', Client: 'عميل', Invoice: 'فاتورة', Task: 'مهمة', User: 'مستخدم', Meeting: 'اجتماع', TimeEntry: 'وقت' }[m] || m);
const formatValue = (v) => v === null || v === undefined ? 'فارغ' : typeof v === 'object' ? JSON.stringify(v) : String(v);

const doFilter = () => router.get(route('audit.index'), { q: search.value, user_id: filterUser.value, action: filterAction.value, model: filterModel.value, from: dateFrom.value, to: dateTo.value }, { preserveState: true, replace: true });
const showChanges = (log) => selectedLog.value = log;
const exportLogs = () => window.open(route('audit.export'), '_blank');
</script>
