<template>
  <AppLayout title="تتبع الوقت">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">تتبع الوقت</h1><p class="page-subtitle">إجمالي هذا الشهر: {{ totalHoursMonth }}h</p></div>
      </div>

      <!-- Live Timer Card -->
      <div class="card bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-indigo-200 text-sm mb-1">التوقيت الحالي</p>
            <div class="text-5xl font-black font-mono tracking-wider">{{ timerDisplay }}</div>
            <div v-if="timerRunning && activeEntry" class="mt-2 text-indigo-200 text-sm">
              {{ activeEntry.project?.name || 'بدون مشروع' }} · {{ activeEntry.task?.title || 'بدون مهمة' }}
            </div>
          </div>
          <div class="flex flex-col gap-3 items-end">
            <div v-if="!timerRunning" class="flex gap-3 items-end">
              <div>
                <select v-model="timerProjectId" class="input bg-white/10 border-white/20 text-white placeholder-white/50 text-sm mb-2">
                  <option value="">اختر مشروعاً</option>
                  <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option>
                </select>
                <select v-model="timerTaskId" class="input bg-white/10 border-white/20 text-white placeholder-white/50 text-sm">
                  <option value="">اختر مهمة (اختياري)</option>
                  <option v-for="t in filteredTasks" :key="t.id" :value="t.id">{{ t.title }}</option>
                </select>
              </div>
              <button @click="startTimer" :disabled="!timerProjectId" class="bg-white text-indigo-600 px-6 py-3 rounded-xl font-bold hover:bg-indigo-50 transition-colors disabled:opacity-50 text-lg flex-shrink-0">
                ▶ بدء
              </button>
            </div>
            <button v-else @click="stopTimer" class="bg-red-500 hover:bg-red-400 text-white px-6 py-3 rounded-xl font-bold transition-colors text-lg">
              ■ إيقاف
            </button>
          </div>
        </div>
      </div>

      <!-- Manual Entry + Filters -->
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Manual Entry -->
        <div class="card">
          <h3 class="font-semibold text-gray-900 border-b pb-3 mb-4">إدخال يدوي</h3>
          <form @submit.prevent="manualSubmit" class="space-y-3">
            <div class="form-group"><label class="label">المشروع *</label><select v-model="manualForm.project_id" class="input" required><option value="">اختر مشروعاً</option><option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option></select></div>
            <div class="form-group"><label class="label">المهمة</label><select v-model="manualForm.task_id" class="input"><option value="">اختياري</option><option v-for="t in manualFilteredTasks" :key="t.id" :value="t.id">{{ t.title }}</option></select></div>
            <div class="form-group"><label class="label">الوصف</label><input v-model="manualForm.description" type="text" class="input" placeholder="ماذا عملت؟" /></div>
            <div class="grid grid-cols-2 gap-2">
              <div class="form-group"><label class="label">البداية</label><input v-model="manualForm.started_at" type="datetime-local" class="input" /></div>
              <div class="form-group"><label class="label">النهاية</label><input v-model="manualForm.ended_at" type="datetime-local" class="input" /></div>
            </div>
            <div class="form-group"><label class="label">أو مدة (دقيقة)</label><input v-model.number="manualForm.duration_minutes" type="number" class="input" min="1" placeholder="90" /></div>
            <button type="submit" :disabled="manualForm.processing" class="btn-primary w-full">{{ manualForm.processing ? 'جارٍ الحفظ...' : 'إضافة الوقت' }}</button>
          </form>
        </div>

        <!-- Entries List -->
        <div class="lg:col-span-3 card p-0 overflow-hidden">
          <!-- Filter Bar -->
          <div class="p-4 border-b border-gray-100 flex flex-wrap gap-3">
            <select v-model="filterProject" @change="doFilter" class="input w-auto text-sm"><option value="">كل المشاريع</option><option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option></select>
            <input v-model="filterDateFrom" @change="doFilter" type="date" class="input w-auto text-sm" />
            <input v-model="filterDateTo" @change="doFilter" type="date" class="input w-auto text-sm" />
          </div>
          <div class="table-wrapper">
            <table class="table">
              <thead><tr><th>الوصف</th><th>المشروع</th><th>المهمة</th><th>المدة</th><th>التاريخ</th><th>الإجراءات</th></tr></thead>
              <tbody>
                <tr v-for="e in entries.data" :key="e.id">
                  <td class="font-medium text-gray-900">{{ e.description || '—' }}</td>
                  <td><span class="text-sm text-indigo-600">{{ e.project?.name || '—' }}</span></td>
                  <td class="text-sm text-gray-500">{{ e.task?.title || '—' }}</td>
                  <td><span class="font-mono text-sm font-semibold text-gray-900">{{ formatDuration(e.duration_seconds) }}</span></td>
                  <td class="text-xs text-gray-400">{{ e.started_at ? new Date(e.started_at).toLocaleDateString('ar-SA') : '—' }}</td>
                  <td>
                    <Link :href="route('time.destroy', e.id)" method="delete" as="button" class="text-xs text-red-400 hover:text-red-600" onclick="return confirm('حذف السجل؟')">حذف</Link>
                  </td>
                </tr>
                <tr v-if="!entries.data?.length"><td colspan="6" class="text-center text-gray-400 py-12">لا توجد سجلات وقت</td></tr>
              </tbody>
            </table>
          </div>
          <div class="px-6 py-4 border-t border-gray-50 flex justify-between items-center">
            <p class="text-sm text-gray-500">إجمالي المدة: <strong>{{ totalFilteredHours }}h</strong></p>
            <Pagination :links="entries.links" :from="entries.from" :to="entries.to" :total="entries.total" />
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/UI/Pagination.vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import { ref, computed, onUnmounted } from 'vue';

const props = defineProps({ entries: Object, projects: Array, tasks: Array, stats: Object, active_entry: Object });

const timerRunning = ref(!!props.active_entry);
const activeEntry = ref(props.active_entry);
const timerSeconds = ref(0);
const timerProjectId = ref('');
const timerTaskId = ref('');
const filterProject = ref('');
const filterDateFrom = ref('');
const filterDateTo = ref('');
let timerInterval = null;

if (timerRunning.value && props.active_entry) {
  const elapsed = Math.floor((Date.now() - new Date(props.active_entry.started_at).getTime()) / 1000);
  timerSeconds.value = elapsed;
  timerInterval = setInterval(() => timerSeconds.value++, 1000);
}

const manualForm = useForm({ project_id: '', task_id: '', description: '', started_at: '', ended_at: '', duration_minutes: '' });

const timerDisplay = computed(() => {
  const h = Math.floor(timerSeconds.value / 3600).toString().padStart(2, '0');
  const m = Math.floor((timerSeconds.value % 3600) / 60).toString().padStart(2, '0');
  const s = (timerSeconds.value % 60).toString().padStart(2, '0');
  return `${h}:${m}:${s}`;
});
const filteredTasks = computed(() => timerProjectId.value ? props.tasks.filter(t => t.project_id == timerProjectId.value) : props.tasks);
const manualFilteredTasks = computed(() => manualForm.project_id ? props.tasks.filter(t => t.project_id == manualForm.project_id) : props.tasks);
const totalHoursMonth = computed(() => props.stats?.total_hours_month || 0);
const totalFilteredHours = computed(() => {
  const total = props.entries.data?.reduce((s, e) => s + (e.duration_seconds || 0), 0) || 0;
  return (total / 3600).toFixed(1);
});
const formatDuration = (seconds) => {
  if (!seconds) return '—';
  const h = Math.floor(seconds / 3600);
  const m = Math.floor((seconds % 3600) / 60);
  return h > 0 ? `${h}h ${m}m` : `${m}m`;
};
const startTimer = () => {
  if (!timerProjectId.value) return;
  router.post(route('time.start'), { project_id: timerProjectId.value, task_id: timerTaskId.value || null }, {
    onSuccess: () => {
      timerRunning.value = true;
      timerSeconds.value = 0;
      timerInterval = setInterval(() => timerSeconds.value++, 1000);
    }
  });
};
const stopTimer = () => {
  router.post(route('time.stop'), {}, {
    onSuccess: () => {
      timerRunning.value = false;
      clearInterval(timerInterval);
      timerSeconds.value = 0;
    }
  });
};
const manualSubmit = () => manualForm.post(route('time.store'), { onSuccess: () => manualForm.reset() });
const doFilter = () => router.get(route('time.index'), { project_id: filterProject.value, from: filterDateFrom.value, to: filterDateTo.value }, { preserveState: true, replace: true });
onUnmounted(() => clearInterval(timerInterval));
</script>
