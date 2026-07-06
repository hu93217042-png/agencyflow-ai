<template>
  <AppLayout title="إدارة العملاء">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">العملاء (CRM)</h1><p class="page-subtitle">{{ clients.total }} عميل إجمالاً</p></div>
        <Link :href="route('clients.create')" class="btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>إضافة عميل</Link>
      </div>
      <!-- Stage Pipeline -->
      <div class="grid grid-cols-3 md:grid-cols-6 gap-3">
        <div v-for="stage in stages" :key="stage.key" :class="['card text-center cursor-pointer hover:shadow-md transition-shadow border-2',activeStage===stage.key?'border-indigo-500':'border-transparent']" @click="filterStage(stage.key)">
          <div :class="['text-2xl font-bold',stage.color]">{{ stageCount(stage.key) }}</div>
          <div class="text-xs text-gray-500 mt-1">{{ stage.label }}</div>
        </div>
      </div>
      <!-- Filters + Search -->
      <div class="flex flex-wrap gap-3">
        <div class="relative flex-1 min-w-48">
          <svg class="absolute start-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input v-model="search" @input="doSearch" type="text" class="input ps-9" placeholder="بحث عن عميل..." />
        </div>
        <select v-model="filterCategory" @change="doSearch" class="input w-auto">
          <option value="">جميع الفئات</option>
          <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>
        <div class="flex rounded-lg border border-gray-200 overflow-hidden">
          <button @click="viewMode='table'" :class="['px-3 py-2 text-sm transition-colors',viewMode==='table'?'bg-indigo-600 text-white':'bg-white text-gray-500 hover:bg-gray-50']">جدول</button>
          <button @click="viewMode='kanban'" :class="['px-3 py-2 text-sm transition-colors',viewMode==='kanban'?'bg-indigo-600 text-white':'bg-white text-gray-500 hover:bg-gray-50']">Kanban</button>
        </div>
      </div>
      <!-- Table View -->
      <div v-if="viewMode==='table'" class="card p-0 overflow-hidden">
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>الشركة</th><th>جهة الاتصال</th><th>البريد الإلكتروني</th><th>المرحلة</th><th>المسؤول</th><th>آخر تواصل</th><th>الإجراءات</th></tr></thead>
            <tbody>
              <tr v-for="c in clients.data" :key="c.id">
                <td><Link :href="route('clients.show',c.id)" class="font-medium text-gray-900 hover:text-indigo-600">{{ c.company_name }}</Link><p v-if="c.category" class="text-xs text-gray-400">{{ c.category?.name }}</p></td>
                <td class="text-gray-600">{{ c.contact_name||'—' }}</td>
                <td class="text-gray-600">{{ c.email||'—' }}</td>
                <td><span :class="stageBadge(c.stage)" class="badge">{{ stageLabel(c.stage) }}</span></td>
                <td>{{ c.assigned_user?.name||'—' }}</td>
                <td class="text-gray-400 text-xs">{{ c.last_contacted_at ? new Date(c.last_contacted_at).toLocaleDateString('ar') : '—' }}</td>
                <td>
                  <div class="flex items-center gap-2">
                    <Link :href="route('clients.edit',c.id)" class="text-gray-400 hover:text-indigo-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></Link>
                    <Link :href="route('clients.destroy',c.id)" method="delete" as="button" class="text-gray-400 hover:text-red-500" onclick="return confirm('هل أنت متأكد؟')"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></Link>
                  </div>
                </td>
              </tr>
              <tr v-if="!clients.data?.length"><td colspan="7" class="text-center text-gray-400 py-12">لا يوجد عملاء</td></tr>
            </tbody>
          </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-50">
          <Pagination :links="clients.links" :from="clients.from" :to="clients.to" :total="clients.total" />
        </div>
      </div>
      <!-- Kanban View -->
      <div v-else class="flex gap-4 overflow-x-auto pb-4">
        <div v-for="stage in stages" :key="stage.key" class="kanban-col flex-shrink-0 w-64">
          <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-semibold text-gray-700">{{ stage.label }}</h3>
            <span class="badge badge-gray text-xs">{{ stageCount(stage.key) }}</span>
          </div>
          <div class="space-y-2">
            <div v-for="c in clientsByStage(stage.key)" :key="c.id" class="kanban-card">
              <Link :href="route('clients.show',c.id)" class="font-medium text-sm text-gray-900 hover:text-indigo-600 block">{{ c.company_name }}</Link>
              <p class="text-xs text-gray-400 mt-1">{{ c.email }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/UI/Pagination.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
const props = defineProps({ clients:Object, categories:Array });
const search = ref('');
const filterCategory = ref('');
const viewMode = ref('table');
const activeStage = ref('');
const stages = [
  {key:'lead',label:'عميل محتمل',color:'text-gray-600'},
  {key:'prospect',label:'اهتمام',color:'text-blue-600'},
  {key:'negotiation',label:'تفاوض',color:'text-yellow-600'},
  {key:'active',label:'نشط',color:'text-green-600'},
  {key:'completed',label:'مكتمل',color:'text-indigo-600'},
  {key:'lost',label:'خسارة',color:'text-red-600'},
];
const stageBadge = (s) => ({lead:'badge-gray',prospect:'badge-blue',negotiation:'badge-yellow',active:'badge-green',completed:'badge-purple',lost:'badge-red'}[s]||'badge-gray');
const stageLabel = (s) => ({lead:'محتمل',prospect:'اهتمام',negotiation:'تفاوض',active:'نشط',completed:'مكتمل',lost:'خسارة'}[s]||s);
const stageCount = (s) => props.clients?.data?.filter(c=>c.stage===s).length||0;
const clientsByStage = (s) => props.clients?.data?.filter(c=>c.stage===s)||[];
const filterStage = (s) => { activeStage.value = activeStage.value===s?'':s; doSearch(); };
const doSearch = () => router.get(route('clients.index'),{search:search.value,stage:activeStage.value,category:filterCategory.value},{preserveState:true,replace:true});
</script>
