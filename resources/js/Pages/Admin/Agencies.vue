<template>
  <div class="min-h-screen bg-gray-50" dir="rtl">
    <nav class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <div class="w-8 h-8 bg-red-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"/></svg></div>
        <span class="font-bold text-gray-900">لوحة تحكم المشرف</span>
        <span class="text-gray-300">|</span>
        <span class="text-gray-600 text-sm">إدارة الوكالات</span>
      </div>
      <div class="flex items-center gap-3">
        <Link :href="route('admin.dashboard')" class="btn-secondary btn-sm">لوحة التحكم</Link>
        <Link :href="route('admin.plans')" class="btn-secondary btn-sm">إدارة الخطط</Link>
        <Link :href="route('logout')" method="post" as="button" class="btn-danger btn-sm">خروج</Link>
      </div>
    </nav>
    <div class="max-w-7xl mx-auto px-6 py-8 space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">إدارة الوكالات ({{ agencies.total }})</h1>
        <div class="flex gap-3">
          <select v-model="filterStatus" @change="doFilter" class="input w-auto text-sm">
            <option value="">جميع الحالات</option>
            <option value="active">نشطة</option><option value="trial">تجريبية</option>
            <option value="suspended">موقوفة</option><option value="cancelled">ملغاة</option>
          </select>
          <input v-model="search" @input="doFilter" type="text" class="input w-64 text-sm" placeholder="البحث باسم الوكالة..." />
        </div>
      </div>

      <div class="card p-0 overflow-hidden">
        <div class="table-wrapper">
          <table class="table">
            <thead>
              <tr>
                <th>الوكالة</th><th>المالك</th><th>الخطة</th><th>الحالة</th>
                <th>العملاء</th><th>المشاريع</th><th>تاريخ التسجيل</th><th>الإجراءات</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="a in agencies.data" :key="a.id">
                <td>
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center text-sm font-bold text-indigo-700">{{ a.name.charAt(0) }}</div>
                    <div>
                      <p class="font-medium text-gray-900">{{ a.name }}</p>
                      <p class="text-xs text-gray-400">{{ a.slug }}</p>
                    </div>
                  </div>
                </td>
                <td>
                  <p class="text-sm font-medium text-gray-900">{{ a.owner?.name }}</p>
                  <p class="text-xs text-gray-400">{{ a.owner?.email }}</p>
                </td>
                <td><span class="badge badge-purple text-xs">{{ a.subscription?.plan?.name || 'بدون خطة' }}</span></td>
                <td>
                  <span :class="['badge text-xs', a.status==='active'?'badge-green':a.status==='trial'?'badge-yellow':a.status==='suspended'?'badge-red':'badge-gray']">
                    {{ {active:'نشطة',trial:'تجريبية',suspended:'موقوفة',cancelled:'ملغاة'}[a.status]||a.status }}
                  </span>
                </td>
                <td class="text-center text-sm font-semibold text-gray-900">{{ a.clients_count || 0 }}</td>
                <td class="text-center text-sm font-semibold text-gray-900">{{ a.projects_count || 0 }}</td>
                <td class="text-xs text-gray-400">{{ new Date(a.created_at).toLocaleDateString('ar-SA') }}</td>
                <td>
                  <div class="flex gap-2">
                    <Link :href="route('admin.agencies.status', a.id)" method="patch" :data="{status: a.status==='active'?'suspended':'active'}" as="button" :class="['text-xs font-medium', a.status==='active'?'text-red-500 hover:underline':'text-green-600 hover:underline']">
                      {{ a.status==='active' ? 'تعليق' : 'تفعيل' }}
                    </Link>
                    <Link :href="route('admin.agencies.status', a.id)" method="patch" :data="{status:'cancelled'}" as="button" class="text-xs text-gray-400 hover:text-red-500 hover:underline" onclick="return confirm('هل تريد إلغاء هذه الوكالة؟')">إلغاء</Link>
                  </div>
                </td>
              </tr>
              <tr v-if="!agencies.data?.length"><td colspan="8" class="text-center text-gray-400 py-12">لا توجد وكالات</td></tr>
            </tbody>
          </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-50">
          <Pagination :links="agencies.links" :from="agencies.from" :to="agencies.to" :total="agencies.total" />
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import Pagination from '@/Components/UI/Pagination.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
defineProps({ agencies: Object });
const filterStatus = ref('');
const search = ref('');
let searchTimeout = null;
const doFilter = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    router.get(route('admin.agencies'), { status: filterStatus.value, search: search.value }, { preserveState: true, replace: true });
  }, 300);
};
</script>
