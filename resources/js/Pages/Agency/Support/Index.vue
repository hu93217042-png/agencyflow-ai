<template>
  <AppLayout title="تذاكر الدعم الفني">
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">تذاكر الدعم الفني</h1><p class="page-subtitle">{{ tickets.total }} تذكرة</p></div>
        <button @click="showCreate=true" class="btn-primary">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          تذكرة جديدة
        </button>
      </div>

      <!-- Status Summary -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div v-for="s in summary" :key="s.label" :class="['card text-center cursor-pointer border-2 transition-all', filterStatus===s.key ? 'border-indigo-500 shadow-md' : 'border-transparent hover:shadow']" @click="filterStatus=filterStatus===s.key?'':s.key; doFilter()">
          <div :class="['text-2xl font-bold', s.color]">{{ s.count }}</div>
          <div class="text-xs text-gray-500 mt-1">{{ s.label }}</div>
        </div>
      </div>

      <!-- Filters -->
      <div class="flex flex-wrap gap-3">
        <div class="relative flex-1 min-w-48">
          <svg class="absolute start-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input v-model="searchQ" @input="doFilter" type="text" class="input ps-9" placeholder="البحث في التذاكر..." />
        </div>
        <select v-model="filterPriority" @change="doFilter" class="input w-auto">
          <option value="">جميع الأولويات</option>
          <option value="low">منخفضة</option><option value="medium">متوسطة</option>
          <option value="high">عالية</option><option value="critical">حرجة</option>
        </select>
        <select v-model="filterCategory" @change="doFilter" class="input w-auto">
          <option value="">جميع الفئات</option>
          <option value="technical">تقني</option><option value="billing">فواتير</option>
          <option value="account">حساب</option><option value="feature">طلب ميزة</option><option value="other">أخرى</option>
        </select>
      </div>

      <!-- Tickets Table -->
      <div class="card p-0 overflow-hidden">
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>التذكرة</th><th>العنوان</th><th>الأولوية</th><th>الفئة</th><th>الحالة</th><th>المُسند إليه</th><th>تاريخ الإنشاء</th><th>آخر رد</th><th></th></tr></thead>
            <tbody>
              <tr v-for="t in tickets.data" :key="t.id" class="cursor-pointer" @click="openTicket(t)">
                <td><span class="font-mono text-xs text-indigo-600">#{{ t.ticket_number }}</span></td>
                <td>
                  <p class="font-medium text-gray-900">{{ t.subject }}</p>
                  <p class="text-xs text-gray-400 truncate max-w-xs">{{ t.last_reply?.body?.slice(0,60) }}</p>
                </td>
                <td><span :class="priorityBadge(t.priority)" class="badge">{{ priorityLabel(t.priority) }}</span></td>
                <td class="text-sm text-gray-600">{{ categoryLabel(t.category) }}</td>
                <td><span :class="statusBadge(t.status)" class="badge">{{ statusLabel(t.status) }}</span></td>
                <td>
                  <div v-if="t.assignee" class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700">{{ t.assignee.name.charAt(0) }}</div>
                    <span class="text-sm text-gray-700">{{ t.assignee.name }}</span>
                  </div>
                  <span v-else class="text-xs text-gray-400">غير محدد</span>
                </td>
                <td class="text-xs text-gray-400">{{ new Date(t.created_at).toLocaleDateString('ar-SA') }}</td>
                <td class="text-xs text-gray-400">{{ t.last_reply_at ? new Date(t.last_reply_at).toLocaleDateString('ar-SA') : '—' }}</td>
                <td>
                  <button @click.stop="openTicket(t)" class="btn-secondary btn-sm">عرض</button>
                </td>
              </tr>
              <tr v-if="!tickets.data?.length"><td colspan="9" class="text-center text-gray-400 py-12">لا توجد تذاكر</td></tr>
            </tbody>
          </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-50">
          <Pagination :links="tickets.links" :from="tickets.from" :to="tickets.to" :total="tickets.total" />
        </div>
      </div>
    </div>

    <!-- Create Ticket Modal -->
    <Modal :show="showCreate" @close="showCreate=false" title="تذكرة دعم جديدة" size="lg">
      <form @submit.prevent="submitTicket" class="space-y-4">
        <div class="form-group"><label class="label">العنوان *</label><input v-model="ticketForm.subject" type="text" class="input" required placeholder="وصف المشكلة بإيجاز..." /></div>
        <div class="grid grid-cols-2 gap-4">
          <div class="form-group"><label class="label">الفئة *</label>
            <select v-model="ticketForm.category" class="input" required>
              <option value="technical">مشكلة تقنية</option><option value="billing">فواتير ومدفوعات</option>
              <option value="account">إعدادات الحساب</option><option value="feature">طلب ميزة</option><option value="other">أخرى</option>
            </select>
          </div>
          <div class="form-group"><label class="label">الأولوية *</label>
            <select v-model="ticketForm.priority" class="input" required>
              <option value="low">منخفضة</option><option value="medium">متوسطة</option>
              <option value="high">عالية</option><option value="critical">حرجة</option>
            </select>
          </div>
        </div>
        <div class="form-group"><label class="label">وصف تفصيلي *</label>
          <textarea v-model="ticketForm.body" rows="5" class="input" required placeholder="اشرح المشكلة بالتفصيل، وضح خطوات إعادة المشكلة إن أمكن..."></textarea>
        </div>
        <div class="form-group">
          <label class="label">مرفقات (اختياري)</label>
          <input type="file" multiple class="input" @change="e => ticketForm.files = e.target.files" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.zip" />
          <p class="text-xs text-gray-400 mt-1">يمكنك رفع صور، مستندات، أو ملفات ضغط (حد أقصى 10 MB لكل ملف)</p>
        </div>
        <div class="flex gap-3 justify-end pt-2">
          <button type="button" @click="showCreate=false" class="btn-secondary">إلغاء</button>
          <button type="submit" :disabled="submitting" class="btn-primary">{{ submitting ? 'جارٍ الإرسال...' : 'إرسال التذكرة' }}</button>
        </div>
      </form>
    </Modal>

    <!-- View Ticket Modal -->
    <Modal :show="!!viewTicket" @close="viewTicket=null" title="تفاصيل التذكرة" size="xl">
      <div v-if="viewTicket" class="space-y-4">
        <div class="flex items-start justify-between">
          <div>
            <div class="flex items-center gap-2 mb-1">
              <span class="font-mono text-sm text-indigo-600">#{{ viewTicket.ticket_number }}</span>
              <span :class="statusBadge(viewTicket.status)" class="badge">{{ statusLabel(viewTicket.status) }}</span>
              <span :class="priorityBadge(viewTicket.priority)" class="badge">{{ priorityLabel(viewTicket.priority) }}</span>
            </div>
            <h3 class="text-lg font-bold text-gray-900">{{ viewTicket.subject }}</h3>
            <p class="text-xs text-gray-400 mt-1">{{ new Date(viewTicket.created_at).toLocaleString('ar-SA') }} · {{ viewTicket.reporter?.name }}</p>
          </div>
          <div class="flex gap-2">
            <select v-model="viewTicket.status" @change="updateTicketStatus" class="input text-sm w-auto">
              <option value="open">مفتوحة</option><option value="in_progress">قيد المعالجة</option>
              <option value="waiting">في الانتظار</option><option value="resolved">محلولة</option><option value="closed">مغلقة</option>
            </select>
          </div>
        </div>
        <!-- Replies -->
        <div class="space-y-4 max-h-96 overflow-y-auto border border-gray-100 rounded-xl p-4">
          <div v-for="reply in viewTicket.replies" :key="reply.id" :class="['p-4 rounded-xl', reply.is_staff ? 'bg-indigo-50 ms-8' : 'bg-gray-50 me-8']">
            <div class="flex items-center gap-2 mb-2">
              <div :class="['w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold', reply.is_staff ? 'bg-indigo-600 text-white' : 'bg-gray-300 text-gray-700']">{{ reply.user?.name?.charAt(0) }}</div>
              <span class="text-sm font-medium text-gray-900">{{ reply.user?.name }}</span>
              <span v-if="reply.is_staff" class="badge badge-purple text-xs">فريق الدعم</span>
              <span class="text-xs text-gray-400 ms-auto">{{ new Date(reply.created_at).toLocaleString('ar-SA') }}</span>
            </div>
            <p class="text-sm text-gray-700 leading-relaxed">{{ reply.body }}</p>
          </div>
        </div>
        <!-- Reply Form -->
        <form @submit.prevent="submitReply" class="space-y-3">
          <textarea v-model="replyBody" rows="3" class="input" placeholder="اكتب ردك هنا..." required></textarea>
          <div class="flex gap-3 justify-end">
            <button type="submit" class="btn-primary btn-sm">إرسال الرد</button>
          </div>
        </form>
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
import axios from 'axios';

const props = defineProps({ tickets: Object, stats: Object });

const showCreate = ref(false);
const viewTicket = ref(null);
const submitting = ref(false);
const filterStatus = ref('');
const filterPriority = ref('');
const filterCategory = ref('');
const searchQ = ref('');
const replyBody = ref('');
const ticketForm = ref({ subject: '', category: 'technical', priority: 'medium', body: '', files: null });

const summary = computed(() => [
  { key: 'open', label: 'مفتوحة', count: props.stats?.open || 0, color: 'text-blue-600' },
  { key: 'in_progress', label: 'قيد المعالجة', count: props.stats?.in_progress || 0, color: 'text-yellow-600' },
  { key: 'resolved', label: 'محلولة', count: props.stats?.resolved || 0, color: 'text-green-600' },
  { key: 'closed', label: 'مغلقة', count: props.stats?.closed || 0, color: 'text-gray-500' },
]);

const priorityBadge = (p) => ({ low: 'badge-gray', medium: 'badge-blue', high: 'badge-yellow', critical: 'badge-red' }[p] || 'badge-gray');
const priorityLabel = (p) => ({ low: 'منخفضة', medium: 'متوسطة', high: 'عالية', critical: 'حرجة' }[p] || p);
const statusBadge = (s) => ({ open: 'badge-blue', in_progress: 'badge-yellow', waiting: 'badge-purple', resolved: 'badge-green', closed: 'badge-gray' }[s] || 'badge-gray');
const statusLabel = (s) => ({ open: 'مفتوحة', in_progress: 'قيد المعالجة', waiting: 'في الانتظار', resolved: 'محلولة', closed: 'مغلقة' }[s] || s);
const categoryLabel = (c) => ({ technical: 'تقني', billing: 'فواتير', account: 'حساب', feature: 'طلب ميزة', other: 'أخرى' }[c] || c);

const doFilter = () => router.get(route('support.index'), { status: filterStatus.value, priority: filterPriority.value, category: filterCategory.value, q: searchQ.value }, { preserveState: true, replace: true });

const openTicket = async (t) => {
  const r = await axios.get(route('support.show', t.id));
  viewTicket.value = r.data.ticket;
};

const submitTicket = async () => {
  submitting.value = true;
  const fd = new FormData();
  Object.entries(ticketForm.value).forEach(([k, v]) => {
    if (k === 'files' && v) Array.from(v).forEach(f => fd.append('files[]', f));
    else if (v) fd.append(k, v);
  });
  router.post(route('support.store'), fd, {
    onSuccess: () => { showCreate.value = false; ticketForm.value = { subject: '', category: 'technical', priority: 'medium', body: '', files: null }; },
    onFinish: () => submitting.value = false
  });
};

const submitReply = () => {
  router.post(route('support.reply', viewTicket.value.id), { body: replyBody.value }, {
    onSuccess: async () => {
      replyBody.value = '';
      const r = await axios.get(route('support.show', viewTicket.value.id));
      viewTicket.value = r.data.ticket;
    }
  });
};

const updateTicketStatus = () => router.patch(route('support.update', viewTicket.value.id), { status: viewTicket.value.status }, { preserveScroll: true });
</script>
