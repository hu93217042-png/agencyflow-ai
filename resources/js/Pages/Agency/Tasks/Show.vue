<template>
  <AppLayout :title="task.title">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
          <Link :href="route('tasks.index')" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
          </Link>
          <div>
            <h1 class="page-title">{{ task.title }}</h1>
            <p class="page-subtitle">
              <Link v-if="task.project" :href="route('projects.show', task.project.id)" class="text-indigo-600 hover:underline">{{ task.project.name }}</Link>
              <span v-else>بدون مشروع</span>
            </p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <span :class="priorityBadge(task.priority)" class="badge">{{ priorityLabel(task.priority) }}</span>
          <span :class="statusBadge(task.status)" class="badge">{{ statusLabel(task.status) }}</span>
          <button @click="showEdit=true" class="btn-secondary btn-sm">تعديل</button>
          <Link :href="route('tasks.destroy', task.id)" method="delete" as="button" class="btn-danger btn-sm" onclick="return confirm('حذف المهمة؟')">حذف</Link>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Description -->
          <div class="card">
            <h3 class="font-semibold text-gray-900 border-b pb-3 mb-4">تفاصيل المهمة</h3>
            <p v-if="task.description" class="text-gray-700 text-sm leading-relaxed">{{ task.description }}</p>
            <p v-else class="text-gray-400 text-sm">لا يوجد وصف لهذه المهمة</p>
          </div>

          <!-- Checklist -->
          <div class="card">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-900">قائمة المراجعة</h3>
              <div class="text-xs text-gray-400">{{ doneChecklist }}/{{ task.checklist?.length || 0 }}</div>
            </div>
            <div v-if="task.checklist?.length" class="mb-3">
              <div class="w-full bg-gray-100 rounded-full h-1.5 mb-3">
                <div class="bg-green-500 h-1.5 rounded-full transition-all" :style="`width:${checklistProgress}%`"></div>
              </div>
            </div>
            <div class="space-y-2">
              <div v-for="item in task.checklist" :key="item.id" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50">
                <input type="checkbox" :checked="!!item.completed_at" @change="toggleChecklist(item.id)" class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer" />
                <span :class="['text-sm flex-1', item.completed_at ? 'line-through text-gray-400' : 'text-gray-700']">{{ item.title }}</span>
              </div>
              <div v-if="!task.checklist?.length" class="text-sm text-gray-400 text-center py-4">لا توجد عناصر في قائمة المراجعة</div>
            </div>
            <div class="flex gap-2 mt-3">
              <input v-model="newChecklistItem" type="text" class="input flex-1" placeholder="إضافة عنصر..." @keyup.enter="addChecklist" />
              <button @click="addChecklist" :disabled="!newChecklistItem.trim()" class="btn-secondary btn-sm">إضافة</button>
            </div>
          </div>

          <!-- Attachments -->
          <div class="card">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-900">المرفقات</h3>
              <label class="btn-secondary btn-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                رفع ملف
                <input type="file" multiple class="sr-only" @change="uploadAttachment" />
              </label>
            </div>
            <div v-if="task.attachments?.length" class="grid grid-cols-2 gap-3">
              <div v-for="att in task.attachments" :key="att.id" class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center flex-shrink-0">
                  <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-medium text-gray-900 truncate">{{ att.name }}</p>
                  <p class="text-xs text-gray-400">{{ att.size }}</p>
                </div>
                <a :href="att.url" download class="text-indigo-600 hover:text-indigo-800">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                </a>
              </div>
            </div>
            <p v-else class="text-sm text-gray-400 text-center py-4">لا توجد مرفقات</p>
          </div>

          <!-- Comments -->
          <div class="card">
            <h3 class="font-semibold text-gray-900 border-b pb-3 mb-4">التعليقات ({{ task.comments?.length || 0 }})</h3>
            <div class="space-y-4 mb-4">
              <div v-for="c in task.comments" :key="c.id" class="flex gap-3">
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700 flex-shrink-0">{{ c.user?.name?.charAt(0) }}</div>
                <div class="flex-1 bg-gray-50 rounded-xl p-3">
                  <div class="flex items-center gap-2 mb-1">
                    <span class="text-sm font-semibold text-gray-900">{{ c.user?.name }}</span>
                    <span class="text-xs text-gray-400">{{ formatDate(c.created_at) }}</span>
                  </div>
                  <p class="text-sm text-gray-700">{{ c.body }}</p>
                </div>
              </div>
              <div v-if="!task.comments?.length" class="text-sm text-gray-400 text-center py-4">لا توجد تعليقات بعد</div>
            </div>
            <div class="flex gap-3">
              <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700 flex-shrink-0">{{ currentUserInitial }}</div>
              <div class="flex-1">
                <textarea v-model="newComment" rows="2" class="input" placeholder="اكتب تعليقك..."></textarea>
                <button @click="submitComment" :disabled="!newComment.trim()" class="btn-primary btn-sm mt-2">إرسال التعليق</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-4">
          <!-- Task Info -->
          <div class="card space-y-4">
            <h3 class="font-semibold text-gray-900 border-b pb-2">معلومات المهمة</h3>
            <!-- Status -->
            <div>
              <p class="text-xs text-gray-500 mb-2">الحالة</p>
              <div class="space-y-1">
                <button v-for="s in statuses" :key="s.key" @click="updateStatus(s.key)" :class="['w-full text-right px-3 py-1.5 rounded-lg text-sm transition-colors', task.status===s.key ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-600 hover:bg-gray-50']">
                  {{ s.label }}
                </button>
              </div>
            </div>
            <!-- Assignee -->
            <div>
              <p class="text-xs text-gray-500 mb-1">المسؤول</p>
              <div v-if="task.assignee" class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700">{{ task.assignee.name.charAt(0) }}</div>
                <span class="text-sm text-gray-700">{{ task.assignee.name }}</span>
              </div>
              <span v-else class="text-sm text-gray-400">غير محدد</span>
            </div>
            <!-- Due Date -->
            <div>
              <p class="text-xs text-gray-500 mb-1">الموعد النهائي</p>
              <p :class="['text-sm font-medium', isOverdue ? 'text-red-500' : 'text-gray-700']">
                {{ task.due_date ? formatDate(task.due_date) : 'غير محدد' }}
                <span v-if="isOverdue" class="badge badge-red text-xs ms-2">متأخرة</span>
              </p>
            </div>
            <!-- Priority -->
            <div>
              <p class="text-xs text-gray-500 mb-1">الأولوية</p>
              <span :class="priorityBadge(task.priority)" class="badge">{{ priorityLabel(task.priority) }}</span>
            </div>
            <!-- Project -->
            <div v-if="task.project">
              <p class="text-xs text-gray-500 mb-1">المشروع</p>
              <Link :href="route('projects.show', task.project.id)" class="text-sm text-indigo-600 hover:underline">{{ task.project.name }}</Link>
            </div>
            <!-- Created -->
            <div>
              <p class="text-xs text-gray-500 mb-1">تاريخ الإنشاء</p>
              <p class="text-sm text-gray-700">{{ formatDate(task.created_at) }}</p>
            </div>
          </div>

          <!-- Time Tracking -->
          <div class="card">
            <h3 class="font-semibold text-gray-900 border-b pb-2 mb-3">تتبع الوقت</h3>
            <div class="text-center py-2">
              <div class="text-3xl font-bold font-mono text-gray-900 mb-3">{{ timerDisplay }}</div>
              <button v-if="!timerRunning" @click="startTimer" class="btn-success w-full">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>
                بدء التوقيت
              </button>
              <button v-else @click="stopTimer" class="btn-danger w-full">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8 7a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1V8a1 1 0 00-1-1H8z" clip-rule="evenodd"/></svg>
                إيقاف التوقيت
              </button>
            </div>
            <div class="mt-3 text-center text-xs text-gray-400">
              إجمالي الوقت: <strong>{{ totalHours }}h</strong>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Modal -->
    <Modal :show="showEdit" @close="showEdit=false" title="تعديل المهمة" size="lg">
      <form @submit.prevent="submitEdit" class="space-y-4">
        <div class="form-group"><label class="label">عنوان المهمة *</label><input v-model="editForm.title" type="text" class="input" required /></div>
        <div class="form-group"><label class="label">الوصف</label><textarea v-model="editForm.description" rows="3" class="input"></textarea></div>
        <div class="grid grid-cols-2 gap-4">
          <div class="form-group"><label class="label">الأولوية</label>
            <select v-model="editForm.priority" class="input"><option value="low">منخفضة</option><option value="medium">متوسطة</option><option value="high">عالية</option><option value="critical">حرجة</option></select>
          </div>
          <div class="form-group"><label class="label">الحالة</label>
            <select v-model="editForm.status" class="input"><option value="todo">للتنفيذ</option><option value="in_progress">قيد العمل</option><option value="review">مراجعة</option><option value="done">مكتمل</option></select>
          </div>
          <div class="form-group"><label class="label">المسؤول</label>
            <select v-model="editForm.assigned_to" class="input"><option value="">غير محدد</option><option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option></select>
          </div>
          <div class="form-group"><label class="label">الموعد النهائي</label><input v-model="editForm.due_date" type="date" class="input" /></div>
        </div>
        <div class="flex gap-3 justify-end pt-2">
          <button type="button" @click="showEdit=false" class="btn-secondary">إلغاء</button>
          <button type="submit" class="btn-primary">حفظ التغييرات</button>
        </div>
      </form>
    </Modal>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/UI/Modal.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed, onUnmounted } from 'vue';

const props = defineProps({ task: Object, users: Array });
const page = usePage();
const showEdit = ref(false);
const newComment = ref('');
const newChecklistItem = ref('');
const timerRunning = ref(false);
const timerSeconds = ref(0);
let timerInterval = null;

const editForm = ref({
  title: props.task.title,
  description: props.task.description || '',
  priority: props.task.priority,
  status: props.task.status,
  assigned_to: props.task.assigned_to || '',
  due_date: props.task.due_date?.slice(0, 10) || '',
});

const statuses = [
  { key: 'todo', label: 'للتنفيذ' }, { key: 'in_progress', label: 'قيد العمل' },
  { key: 'review', label: 'مراجعة' }, { key: 'done', label: 'مكتمل' },
];

const currentUserInitial = computed(() => page.props.auth?.user?.name?.charAt(0)?.toUpperCase() || 'U');
const isOverdue = computed(() => props.task.due_date && new Date(props.task.due_date) < new Date() && props.task.status !== 'done');
const doneChecklist = computed(() => props.task.checklist?.filter(i => i.completed_at)?.length || 0);
const checklistProgress = computed(() => props.task.checklist?.length ? (doneChecklist.value / props.task.checklist.length) * 100 : 0);
const totalHours = computed(() => {
  const entries = props.task.time_entries || [];
  const total = entries.reduce((s, e) => s + (e.duration_minutes || 0), 0);
  return (total / 60).toFixed(1);
});
const timerDisplay = computed(() => {
  const h = Math.floor(timerSeconds.value / 3600).toString().padStart(2, '0');
  const m = Math.floor((timerSeconds.value % 3600) / 60).toString().padStart(2, '0');
  const s = (timerSeconds.value % 60).toString().padStart(2, '0');
  return `${h}:${m}:${s}`;
});

const formatDate = (d) => d ? new Date(d).toLocaleDateString('ar-SA') : '—';
const priorityBadge = (p) => ({ low: 'badge-gray', medium: 'badge-blue', high: 'badge-yellow', critical: 'badge-red' }[p] || 'badge-gray');
const priorityLabel = (p) => ({ low: 'منخفضة', medium: 'متوسطة', high: 'عالية', critical: 'حرجة' }[p] || p);
const statusBadge = (s) => ({ todo: 'badge-gray', in_progress: 'badge-blue', review: 'badge-yellow', done: 'badge-green', cancelled: 'badge-red' }[s] || 'badge-gray');
const statusLabel = (s) => ({ todo: 'للتنفيذ', in_progress: 'قيد العمل', review: 'مراجعة', done: 'مكتمل', cancelled: 'ملغاة' }[s] || s);

const updateStatus = (status) => router.patch(route('tasks.update', props.task.id), { status }, { preserveScroll: true });
const submitEdit = () => router.patch(route('tasks.update', props.task.id), editForm.value, { onSuccess: () => showEdit.value = false });
const submitComment = () => {
  if (!newComment.value.trim()) return;
  router.post(route('tasks.comments', props.task.id), { body: newComment.value }, { preserveScroll: true, onSuccess: () => newComment.value = '' });
};
const addChecklist = () => {
  if (!newChecklistItem.value.trim()) return;
  router.post(route('tasks.update', props.task.id), { checklist_item: newChecklistItem.value }, { preserveScroll: true, onSuccess: () => newChecklistItem.value = '' });
};
const toggleChecklist = (id) => router.patch(route('tasks.update', props.task.id), { toggle_checklist: id }, { preserveScroll: true });
const uploadAttachment = (e) => {
  const fd = new FormData();
  Array.from(e.target.files).forEach(f => fd.append('files[]', f));
  router.post(route('tasks.attachments', props.task.id), fd, { preserveScroll: true });
};
const startTimer = () => {
  timerRunning.value = true;
  router.post(route('time.start'), { task_id: props.task.id, project_id: props.task.project_id });
  timerInterval = setInterval(() => timerSeconds.value++, 1000);
};
const stopTimer = () => {
  timerRunning.value = false;
  clearInterval(timerInterval);
  router.post(route('time.stop'));
  timerSeconds.value = 0;
};
onUnmounted(() => clearInterval(timerInterval));
</script>
