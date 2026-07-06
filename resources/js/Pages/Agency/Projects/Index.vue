<template>
  <AppLayout title="المشاريع">
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">المشاريع</h1><p class="page-subtitle">{{ projects.total }} مشروع</p></div>
        <Link :href="route('projects.create')" class="btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>مشروع جديد</Link>
      </div>
      <!-- Status Summary -->
      <div class="grid grid-cols-3 md:grid-cols-6 gap-3">
        <div v-for="s in statusList" :key="s.key" :class="['card text-center cursor-pointer transition-all border-2',activeStatus===s.key?'border-indigo-500 shadow-md':'border-transparent hover:shadow']" @click="filterStatus(s.key)">
          <div :class="['text-xl font-bold',s.color]">{{ projects.data?.filter(p=>p.status===s.key).length }}</div>
          <div class="text-xs text-gray-500 mt-1">{{ s.label }}</div>
        </div>
      </div>
      <!-- Search -->
      <div class="flex gap-3">
        <div class="relative flex-1">
          <svg class="absolute start-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input v-model="search" @input="doSearch" type="text" class="input ps-9" placeholder="بحث في المشاريع..." />
        </div>
        <select v-model="filterClient" @change="doSearch" class="input w-auto">
          <option value="">جميع العملاء</option>
          <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.company_name }}</option>
        </select>
      </div>
      <!-- Projects Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <Link v-for="p in projects.data" :key="p.id" :href="route('projects.show',p.id)" class="card-hover block group">
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="font-semibold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ p.name }}</h3>
              <p class="text-sm text-gray-400 mt-0.5">{{ p.client?.company_name||'بدون عميل' }}</p>
            </div>
            <span :class="statusBadge(p.status)" class="badge text-xs flex-shrink-0">{{ statusLabel(p.status) }}</span>
          </div>
          <!-- Progress -->
          <div class="mb-3">
            <div class="flex justify-between text-xs text-gray-400 mb-1"><span>التقدم</span><span>{{ p.progress }}%</span></div>
            <div class="w-full bg-gray-100 rounded-full h-2"><div :class="progressColor(p.progress)" class="h-2 rounded-full transition-all" :style="`width:${p.progress}%`"></div></div>
          </div>
          <div class="flex items-center justify-between text-xs text-gray-400">
            <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>{{ p.tasks_count }} مهمة</span>
            <span v-if="p.end_date" class="flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>{{ new Date(p.end_date).toLocaleDateString('ar') }}</span>
            <span v-if="p.budget" class="font-medium text-gray-600">${{ Number(p.budget).toLocaleString() }}</span>
          </div>
        </Link>
        <div v-if="!projects.data?.length" class="col-span-3 card text-center py-16 text-gray-400">
          <svg class="w-12 h-12 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01"/></svg>
          <p class="font-medium">لا توجد مشاريع</p>
          <Link :href="route('projects.create')" class="btn-primary mt-4 inline-flex">إنشاء مشروع</Link>
        </div>
      </div>
      <div class="flex justify-center">
        <Pagination :links="projects.links" :from="projects.from" :to="projects.to" :total="projects.total" />
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/UI/Pagination.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
const props = defineProps({ projects:Object, clients:Array, statuses:Array });
const search = ref('');
const filterClient = ref('');
const activeStatus = ref('');
const statusList = [
  {key:'planning',label:'تخطيط',color:'text-gray-600'},{key:'active',label:'نشط',color:'text-blue-600'},
  {key:'on_hold',label:'معلق',color:'text-yellow-600'},{key:'review',label:'مراجعة',color:'text-purple-600'},
  {key:'completed',label:'مكتمل',color:'text-green-600'},{key:'cancelled',label:'ملغى',color:'text-red-600'},
];
const statusBadge=(s)=>({planning:'badge-gray',active:'badge-blue',on_hold:'badge-yellow',review:'badge-purple',completed:'badge-green',cancelled:'badge-red'}[s]||'badge-gray');
const statusLabel=(s)=>({planning:'تخطيط',active:'نشط',on_hold:'معلق',review:'مراجعة',completed:'مكتمل',cancelled:'ملغى'}[s]||s);
const progressColor=(p)=>p>=80?'bg-green-500':p>=50?'bg-blue-500':p>=25?'bg-yellow-500':'bg-gray-300';
const filterStatus=(s)=>{activeStatus.value=activeStatus.value===s?'':s;doSearch();};
const doSearch=()=>router.get(route('projects.index'),{search:search.value,status:activeStatus.value,client_id:filterClient.value},{preserveState:true,replace:true});
</script>
