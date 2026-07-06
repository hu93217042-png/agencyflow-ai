<template>
  <AppLayout :title="project.name">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
          <Link :href="route('projects.index')" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
          </Link>
          <div>
            <h1 class="page-title">{{ project.name }}</h1>
            <p class="page-subtitle">{{ project.client?.company_name || 'بدون عميل' }}</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <span :class="statusBadge(project.status)" class="badge">{{ statusLabel(project.status) }}</span>
          <Link :href="route('projects.edit', project.id)" class="btn-secondary btn-sm">تعديل</Link>
          <Link :href="route('projects.destroy', project.id)" method="delete" as="button" class="btn-danger btn-sm" onclick="return confirm('هل تريد حذف هذا المشروع؟')">حذف</Link>
        </div>
      </div>

      <!-- Stats -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="card text-center">
          <div class="text-2xl font-bold text-indigo-600">{{ project.progress }}%</div>
          <div class="text-sm text-gray-500 mt-1">التقدم</div>
          <div class="w-full bg-gray-100 rounded-full h-2 mt-2"><div class="bg-indigo-500 h-2 rounded-full" :style="`width:${project.progress}%`"></div></div>
        </div>
        <div class="card text-center">
          <div class="text-2xl font-bold text-gray-900">{{ totalTasks }}</div>
          <div class="text-sm text-gray-500 mt-1">إجمالي المهام</div>
        </div>
        <div class="card text-center">
          <div class="text-2xl font-bold text-green-600">{{ doneTasks }}</div>
          <div class="text-sm text-gray-500 mt-1">مهام مكتملة</div>
        </div>
        <div class="card text-center">
          <div class="text-2xl font-bold text-gray-900">{{ project.budget ? '$'+Number(project.budget).toLocaleString() : '—' }}</div>
          <div class="text-sm text-gray-500 mt-1">الميزانية</div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kanban Board -->
        <div class="lg:col-span-2">
          <div v-if="project.boards?.[0]" class="space-y-4">
            <div class="flex items-center justify-between">
              <h2 class="font-semibold text-gray-900">لوحة Kanban</h2>
              <button @click="showAddTask=true" class="btn-primary btn-sm">+ مهمة جديدة</button>
            </div>
            <div class="flex gap-4 overflow-x-auto pb-4">
              <div v-for="col in project.boards[0].columns" :key="col.id" class="kanban-col min-w-[260px]">
                <div class="flex items-center justify-between mb-3">
                  <span class="font-medium text-gray-700 text-sm">{{ col.name }}</span>
                  <span class="badge badge-gray text-xs">{{ col.tasks?.length || 0 }}</span>
                </div>
                <div class="space-y-2">
                  <div v-for="task in col.tasks" :key="task.id" class="kanban-card">
                    <Link :href="route('tasks.show', task.id)" class="block">
                      <p class="text-sm font-medium text-gray-900 mb-2">{{ task.title }}</p>
                      <div class="flex items-center justify-between">
                        <span :class="priorityBadge(task.priority)" class="badge text-xs">{{ priorityLabel(task.priority) }}</span>
                        <div v-if="task.assignee" class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700">{{ task.assignee.name.charAt(0) }}</div>
                      </div>
                    </Link>
                  </div>
                  <p v-if="!col.tasks?.length" class="text-xs text-gray-400 text-center py-4">لا توجد مهام</p>
                </div>
              </div>
            </div>
          </div>
          <div v-else class="card text-center py-12 text-gray-400">
            <p>لا توجد لوحة مهام لهذا المشروع</p>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-4">
          <!-- Details -->
          <div class="card space-y-3">
            <h3 class="font-semibold text-gray-900 border-b pb-2">تفاصيل المشروع</h3>
            <div class="space-y-2 text-sm">
              <div class="flex justify-between"><span class="text-gray-500">الأولوية</span><span :class="priorityBadge(project.priority)" class="badge">{{ priorityLabel(project.priority) }}</span></div>
              <div v-if="project.start_date" class="flex justify-between"><span class="text-gray-500">تاريخ البداية</span><span>{{ formatDate(project.start_date) }}</span></div>
              <div v-if="project.end_date" class="flex justify-between"><span class="text-gray-500">تاريخ الانتهاء</span><span>{{ formatDate(project.end_date) }}</span></div>
              <div v-if="project.creator" class="flex justify-between"><span class="text-gray-500">أنشأه</span><span>{{ project.creator.name }}</span></div>
            </div>
            <div v-if="project.description" class="pt-2 border-t">
              <p class="text-xs text-gray-500 mb-1">الوصف</p>
              <p class="text-sm text-gray-700">{{ project.description }}</p>
            </div>
          </div>

          <!-- Team Members -->
          <div class="card">
            <h3 class="font-semibold text-gray-900 border-b pb-2 mb-3">أعضاء الفريق</h3>
            <div v-if="project.members?.length" class="space-y-2">
              <div v-for="m in project.members" :key="m.id" class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-sm font-bold text-indigo-700">{{ m.name.charAt(0) }}</div>
                <div><p class="text-sm font-medium text-gray-900">{{ m.name }}</p><p class="text-xs text-gray-400">{{ m.pivot?.role || 'عضو' }}</p></div>
              </div>
            </div>
            <p v-else class="text-sm text-gray-400 text-center py-4">لا يوجد أعضاء</p>
          </div>

          <!-- Milestones -->
          <div class="card">
            <h3 class="font-semibold text-gray-900 border-b pb-2 mb-3">المراحل</h3>
            <div v-if="project.milestones?.length" class="space-y-3">
              <div v-for="m in project.milestones" :key="m.id" class="flex items-start gap-3">
                <div :class="['w-4 h-4 rounded-full mt-0.5 flex-shrink-0', m.completed_at ? 'bg-green-500' : 'bg-gray-200']"></div>
                <div>
                  <p :class="['text-sm font-medium', m.completed_at ? 'text-gray-400 line-through' : 'text-gray-900']">{{ m.name }}</p>
                  <p v-if="m.due_date" class="text-xs text-gray-400">{{ formatDate(m.due_date) }}</p>
                </div>
              </div>
            </div>
            <p v-else class="text-sm text-gray-400 text-center py-4">لا توجد مراحل</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Add Task Modal -->
    <Modal :show="showAddTask" @close="showAddTask=false" title="إضافة مهمة جديدة">
      <form @submit.prevent="submitTask" class="space-y-4">
        <div class="form-group"><label class="label">اسم المهمة *</label><input v-model="taskForm.title" type="text" class="input" required /></div>
        <div class="form-group"><label class="label">الأولوية</label>
          <select v-model="taskForm.priority" class="input"><option value="low">منخفضة</option><option value="medium">متوسطة</option><option value="high">عالية</option><option value="critical">حرجة</option></select>
        </div>
        <div class="form-group"><label class="label">الموعد النهائي</label><input v-model="taskForm.due_date" type="date" class="input" /></div>
        <div class="flex gap-3 justify-end pt-2">
          <button type="button" @click="showAddTask=false" class="btn-secondary">إلغاء</button>
          <button type="submit" class="btn-primary">إضافة المهمة</button>
        </div>
      </form>
    </Modal>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/UI/Modal.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
const props = defineProps({ project: Object });
const showAddTask = ref(false);
const taskForm = ref({ title:'', priority:'medium', due_date:'', project_id: props.project.id });
const allTasks = computed(() => props.project.boards?.[0]?.columns?.flatMap(c => c.tasks||[]) || []);
const totalTasks = computed(() => allTasks.value.length);
const doneTasks = computed(() => allTasks.value.filter(t => t.status === 'done').length);
const formatDate = (d) => d ? new Date(d).toLocaleDateString('ar-SA') : '—';
const statusBadge = (s) => ({ planning:'badge-gray', active:'badge-blue', on_hold:'badge-yellow', review:'badge-purple', completed:'badge-green', cancelled:'badge-red' }[s]||'badge-gray');
const statusLabel = (s) => ({ planning:'تخطيط', active:'نشط', on_hold:'معلق', review:'مراجعة', completed:'مكتمل', cancelled:'ملغى' }[s]||s);
const priorityBadge = (p) => ({ low:'badge-gray', medium:'badge-blue', high:'badge-yellow', critical:'badge-red' }[p]||'badge-gray');
const priorityLabel = (p) => ({ low:'منخفضة', medium:'متوسطة', high:'عالية', critical:'حرجة' }[p]||p);
const submitTask = () => {
  router.post(route('tasks.store'), taskForm.value, { onSuccess: () => { showAddTask.value = false; taskForm.value.title = ''; } });
};
</script>
