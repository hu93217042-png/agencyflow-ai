<template>
  <div class="min-h-screen bg-gray-50" dir="rtl">
    <nav class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <div class="w-8 h-8 bg-red-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"/></svg></div>
        <span class="font-bold text-gray-900">لوحة تحكم المشرف</span>
        <span class="text-gray-300">|</span>
        <span class="text-gray-600 text-sm">إدارة خطط الاشتراك</span>
      </div>
      <div class="flex items-center gap-3">
        <Link :href="route('admin.dashboard')" class="btn-secondary btn-sm">لوحة التحكم</Link>
        <Link :href="route('admin.agencies')" class="btn-secondary btn-sm">الوكالات</Link>
        <Link :href="route('logout')" method="post" as="button" class="btn-danger btn-sm">خروج</Link>
      </div>
    </nav>
    <div class="max-w-6xl mx-auto px-6 py-8 space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">خطط الاشتراك</h1>
        <button @click="showCreate=true" class="btn-primary">+ خطة جديدة</button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div v-for="plan in plans" :key="plan.id" :class="['card relative', plan.is_popular ? 'border-2 border-indigo-500' : '']">
          <div v-if="plan.is_popular" class="absolute -top-3 left-1/2 -translate-x-1/2 bg-indigo-600 text-white text-xs font-bold px-3 py-1 rounded-full">الأكثر شيوعاً</div>
          <div class="text-center mb-4">
            <h3 class="text-xl font-bold text-gray-900">{{ plan.name }}</h3>
            <div class="mt-2">
              <span class="text-3xl font-black text-indigo-600">${{ plan.price_monthly }}</span>
              <span class="text-gray-400 text-sm">/شهر</span>
            </div>
            <div v-if="plan.price_yearly" class="text-sm text-green-600 mt-1">أو ${{ plan.price_yearly }}/سنة (وفر {{ Math.round((1-plan.price_yearly/(plan.price_monthly*12))*100) }}%)</div>
          </div>
          <div class="space-y-2 mb-6">
            <div class="flex items-center justify-between text-sm py-1 border-b border-gray-50">
              <span class="text-gray-500">المستخدمون</span>
              <span class="font-medium">{{ plan.max_users === -1 ? 'غير محدود' : plan.max_users }}</span>
            </div>
            <div class="flex items-center justify-between text-sm py-1 border-b border-gray-50">
              <span class="text-gray-500">العملاء</span>
              <span class="font-medium">{{ plan.max_clients === -1 ? 'غير محدود' : plan.max_clients }}</span>
            </div>
            <div class="flex items-center justify-between text-sm py-1 border-b border-gray-50">
              <span class="text-gray-500">المشاريع</span>
              <span class="font-medium">{{ plan.max_projects === -1 ? 'غير محدود' : plan.max_projects }}</span>
            </div>
            <div class="flex items-center justify-between text-sm py-1 border-b border-gray-50">
              <span class="text-gray-500">AI استخدامات/شهر</span>
              <span class="font-medium">{{ plan.ai_requests_per_month === -1 ? 'غير محدود' : plan.ai_requests_per_month }}</span>
            </div>
            <div class="flex items-center justify-between text-sm py-1">
              <span class="text-gray-500">التخزين (GB)</span>
              <span class="font-medium">{{ plan.storage_gb }}</span>
            </div>
          </div>
          <div class="text-center text-sm text-gray-400 mb-4">
            <span class="font-semibold text-gray-900">{{ plan.subscriptions_count || 0 }}</span> مشترك نشط
          </div>
          <button @click="editPlan(plan)" class="btn-secondary w-full btn-sm">تعديل الخطة</button>
        </div>
      </div>

      <!-- Edit / Create Modal -->
      <Modal :show="showCreate || editingPlan" @close="closeModal" :title="editingPlan ? 'تعديل الخطة' : 'خطة جديدة'">
        <form @submit.prevent="submitPlan" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group col-span-2"><label class="label">اسم الخطة *</label><input v-model="planForm.name" type="text" class="input" required /></div>
            <div class="form-group"><label class="label">السعر الشهري ($) *</label><input v-model.number="planForm.price_monthly" type="number" class="input" min="0" step="0.01" required /></div>
            <div class="form-group"><label class="label">السعر السنوي ($)</label><input v-model.number="planForm.price_yearly" type="number" class="input" min="0" step="0.01" /></div>
            <div class="form-group"><label class="label">أقصى مستخدمين (-1 = غير محدود)</label><input v-model.number="planForm.max_users" type="number" class="input" /></div>
            <div class="form-group"><label class="label">أقصى عملاء</label><input v-model.number="planForm.max_clients" type="number" class="input" /></div>
            <div class="form-group"><label class="label">أقصى مشاريع</label><input v-model.number="planForm.max_projects" type="number" class="input" /></div>
            <div class="form-group"><label class="label">طلبات AI/شهر</label><input v-model.number="planForm.ai_requests_per_month" type="number" class="input" /></div>
            <div class="form-group"><label class="label">التخزين (GB)</label><input v-model.number="planForm.storage_gb" type="number" class="input" /></div>
            <div class="form-group col-span-2 flex items-center gap-3">
              <input v-model="planForm.is_popular" type="checkbox" id="popular" class="w-4 h-4 text-indigo-600" />
              <label for="popular" class="text-sm font-medium text-gray-700">الخطة الأكثر شيوعاً</label>
            </div>
            <div class="form-group col-span-2 flex items-center gap-3">
              <input v-model="planForm.is_active" type="checkbox" id="active" class="w-4 h-4 text-indigo-600" />
              <label for="active" class="text-sm font-medium text-gray-700">الخطة نشطة</label>
            </div>
          </div>
          <div class="flex gap-3 justify-end pt-2">
            <button type="button" @click="closeModal" class="btn-secondary">إلغاء</button>
            <button type="submit" class="btn-primary">{{ editingPlan ? 'حفظ التغييرات' : 'إنشاء الخطة' }}</button>
          </div>
        </form>
      </Modal>
    </div>
  </div>
</template>
<script setup>
import Modal from '@/Components/UI/Modal.vue';
import Pagination from '@/Components/UI/Pagination.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
defineProps({ plans: Array });
const showCreate = ref(false);
const editingPlan = ref(null);
const planForm = ref({ name: '', price_monthly: 0, price_yearly: null, max_users: 5, max_clients: -1, max_projects: -1, ai_requests_per_month: 100, storage_gb: 10, is_popular: false, is_active: true });
const editPlan = (plan) => { editingPlan.value = plan; Object.assign(planForm.value, plan); };
const closeModal = () => { showCreate.value = false; editingPlan.value = null; planForm.value = { name:'',price_monthly:0,price_yearly:null,max_users:5,max_clients:-1,max_projects:-1,ai_requests_per_month:100,storage_gb:10,is_popular:false,is_active:true }; };
const submitPlan = () => {
  if (editingPlan.value) {
    router.patch(route('admin.plans.update', editingPlan.value.id), planForm.value, { onSuccess: closeModal });
  } else {
    router.post(route('admin.plans'), planForm.value, { onSuccess: closeModal });
  }
};
</script>
