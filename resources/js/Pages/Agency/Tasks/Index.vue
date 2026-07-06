<template>
  <AppLayout title="إدارة المهام">
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">المهام</h1><p class="page-subtitle">{{ tasks.total }} مهمة</p></div>
        <button @click="showCreate=true" class="btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>مهمة جديدة</button>
      </div>
      <!-- Filters -->
      <div class="flex flex-wrap gap-3">
        <select v-model="filterProject" @change="doFilter" class="input w-auto"><option value="">جميع المشاريع</option><option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option></select>
        <select v-model="filterStatus" @change="doFilter" class="input w-auto"><option value="">جميع الحالات</option><option value="todo">للتنفيذ</option><option value="in_progress">قيد العمل</option><option value="review">مراجعة</option><option value="done">مكتمل</option></select>
        <select v-model="filterPriority" @change="doFilter" class="input w-auto"><option value="">جميع الأولويات</option><option value="low">منخفضة</option><option value="medium">متوسطة</option><option value="high">عالية</option><option value="critical">حرجة</option></select>
        <select v-model="filterAssigned" @change="doFilter" class="input w-auto"><option value="">جميع الموظفين</option><option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option></select>
      </div>
      <!-- Tasks Table -->
      <div class="card p-0 overflow-hidden">
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>المهمة</th><th>المشروع</th><th>الأولوية</th><th>الحالة</th><th>المسؤول</th><th>الموعد النهائي</th><th>الإجراءات</th></tr></thead>
            <tbody>
              <tr v-for="t in tasks.data" :key="t.id">
                <td>
                  <Link :href="route('tasks.show',t.id)" class="font-medium text-gray-900 hover:text-indigo-600 block">{{ t.title }}</Link>
                  <span v-if="t.due_date && new Date(t.due_date)<new Date() && t.status!=='done'" class="text-xs text-red-500">متأخرة</span>
                </td>
                <td><Link :href="route('projects.show',t.project?.id)" class="text-sm text-indigo-600 hover:underline">{{ t.project?.name }}</Link></td>
                <td><span :class="priorityBadge(t.priority)" class="badge">{{ priorityLabel(t.priority) }}</span></td>
                <td><span :class="statusBadge(t.status)" class="badge">{{ statusLabel(t.status) }}</span></td>
                <td>
                  <div v-if="t.assignee" class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700">{{ t.assignee.name.charAt(0) }}</div>
                    <span class="text-sm text-gray-600">{{ t.assignee.name }}</span>
                  </div>
                  <span v-else class="text-gray-400 text-sm">غير محدد</span>
                </td>
                <td :class="['text-sm',isOverdue(t)?'text-red-500 font-medium':'text-gray-500']">{{ t.due_date ? new Date(t.due_date).toLocaleDateString('ar') : '—' }}</td>
                <td>
                  <div class="flex items-center gap-2">
                    <Link :href="route('tasks.show',t.id)" class="text-gray-400 hover:text-indigo-600 text-xs">تفاصيل</Link>
                    <Link :href="route('tasks.destroy',t.id)" method="delete" as="button" class="text-gray-400 hover:text-red-500 text-xs" onclick="return confirm('حذف المهمة؟')">حذف</Link>
                  </div>
                </td>
              </tr>
              <tr v-if="!tasks.data?.length"><td colspan="7" class="text-center text-gray-400 py-12">لا توجد مهام</td></tr>
            </tbody>
          </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-50">
          <Pagination :links="tasks.links" :from="tasks.from" :to="tasks.to" :total="tasks.total" />
        </div>
      </div>
    </div>
    <!-- Create Modal -->
    <Modal :show="showCreate" title="مهمة جديدة" @close="showCreate=false" size="lg">
      <form @submit.prevent="createTask" class="space-y-4">
        <div class="form-group"><label class="label">عنوان المهمة *</label><input v-model="form.title" type="text" class="input" required /></div>
        <div class="grid grid-cols-2 gap-4">
          <div class="form-group"><label class="label">المشروع *</label><select v-model="form.project_id" class="input" required><option value="">اختر مشروعاً</option><option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option></select></div>
          <div class="form-group"><label class="label">المسؤول</label><select v-model="form.assigned_to" class="input"><option value="">اختر موظفاً</option><option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option></select></div>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div class="form-group"><label class="label">الأولوية</label><select v-model="form.priority" class="input"><option value="low">منخفضة</option><option value="medium">متوسطة</option><option value="high">عالية</option><option value="critical">حرجة</option></select></div>
          <div class="form-group"><label class="label">الموعد النهائي</label><input v-model="form.due_date" type="date" class="input" /></div>
        </div>
        <div class="form-group"><label class="label">الوصف</label><textarea v-model="form.description" rows="3" class="input"></textarea></div>
        <div class="flex gap-3 justify-end">
          <button type="button" @click="showCreate=false" class="btn-secondary">إلغاء</button>
          <button type="submit" :disabled="form.processing" class="btn-primary">{{ form.processing?'جارٍ الإنشاء...':'إنشاء المهمة' }}</button>
        </div>
      </form>
    </Modal>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/UI/Modal.vue';
import Pagination from '@/Components/UI/Pagination.vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
const props = defineProps({ tasks:Object, projects:Array, users:Array });
const showCreate = ref(false);
const filterProject = ref('');
const filterStatus = ref('');
const filterPriority = ref('');
const filterAssigned = ref('');
const form = useForm({ title:'', project_id:'', assigned_to:'', priority:'medium', due_date:'', description:'' });
const doFilter = () => router.get(route('tasks.index'),{project_id:filterProject.value,status:filterStatus.value,priority:filterPriority.value,assigned_to:filterAssigned.value},{preserveState:true,replace:true});
const createTask = () => form.post(route('tasks.store'),{onSuccess:()=>{showCreate.value=false;form.reset();}});
const isOverdue = (t) => t.due_date && new Date(t.due_date)<new Date() && t.status!=='done';
const priorityBadge=(p)=>({low:'badge-gray',medium:'badge-blue',high:'badge-yellow',critical:'badge-red'}[p]||'badge-gray');
const priorityLabel=(p)=>({low:'منخفضة',medium:'متوسطة',high:'عالية',critical:'حرجة'}[p]||p);
const statusBadge=(s)=>({todo:'badge-gray',in_progress:'badge-blue',review:'badge-yellow',done:'badge-green',cancelled:'badge-red'}[s]||'badge-gray');
const statusLabel=(s)=>({todo:'للتنفيذ',in_progress:'قيد العمل',review:'مراجعة',done:'مكتمل',cancelled:'ملغاة'}[s]||s);
</script>
