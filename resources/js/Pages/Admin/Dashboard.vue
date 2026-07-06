<template>
  <div class="min-h-screen bg-gray-50" dir="rtl">
    <nav class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 bg-red-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"/></svg></div>
        <span class="font-bold text-gray-900">لوحة تحكم المشرف</span>
      </div>
      <Link :href="route('logout')" method="post" as="button" class="btn-secondary btn-sm">خروج</Link>
    </nav>
    <div class="max-w-7xl mx-auto px-6 py-8 space-y-6">
      <h1 class="text-2xl font-bold text-gray-900">نظرة عامة على المنصة</h1>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="card text-center"><div class="text-2xl font-bold text-indigo-600">{{ stats.total_agencies }}</div><div class="text-sm text-gray-500 mt-1">إجمالي الوكالات</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-green-600">{{ stats.active_agencies }}</div><div class="text-sm text-gray-500 mt-1">وكالات نشطة</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-yellow-600">{{ stats.trial_agencies }}</div><div class="text-sm text-gray-500 mt-1">في فترة تجريبية</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-gray-900">{{ stats.total_users }}</div><div class="text-sm text-gray-500 mt-1">إجمالي المستخدمين</div></div>
      </div>
      <div class="grid grid-cols-3 gap-4">
        <div class="card text-center"><div class="text-2xl font-bold text-green-700">${{ Number(stats.total_revenue||0).toLocaleString() }}</div><div class="text-sm text-gray-500 mt-1">إجمالي الإيرادات</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-indigo-600">${{ Number(stats.mrr||0).toLocaleString() }}</div><div class="text-sm text-gray-500 mt-1">الإيراد الشهري (MRR)</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-blue-600">{{ stats.active_subscriptions }}</div><div class="text-sm text-gray-500 mt-1">اشتراكات نشطة</div></div>
      </div>
      <!-- Nav Links -->
      <div class="flex gap-3">
        <Link :href="route('admin.agencies')" class="btn-secondary">إدارة الوكالات</Link>
        <Link :href="route('admin.plans')" class="btn-secondary">إدارة الخطط</Link>
      </div>
      <!-- Recent Agencies Table -->
      <div class="card p-0 overflow-hidden">
        <div class="p-4 border-b border-gray-100"><h2 class="font-semibold text-gray-900">آخر الوكالات المسجلة</h2></div>
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>الوكالة</th><th>المالك</th><th>الخطة</th><th>الحالة</th><th>تاريخ التسجيل</th><th>الإجراءات</th></tr></thead>
            <tbody>
              <tr v-for="a in recent_agencies" :key="a.id">
                <td class="font-medium text-gray-900">{{ a.name }}</td>
                <td class="text-gray-500 text-sm">{{ a.owner?.name }}</td>
                <td><span class="badge badge-purple">{{ a.subscription?.plan?.name||'بدون خطة' }}</span></td>
                <td><span :class="['badge',a.status==='active'?'badge-green':a.status==='trial'?'badge-yellow':a.status==='suspended'?'badge-red':'badge-gray']">{{ {active:'نشط',trial:'تجريبي',suspended:'موقوف',cancelled:'ملغى'}[a.status]||a.status }}</span></td>
                <td class="text-gray-400 text-xs">{{ new Date(a.created_at).toLocaleDateString('ar') }}</td>
                <td>
                  <Link :href="route('admin.agencies.status',a.id)" method="patch" :data="{status:a.status==='active'?'suspended':'active'}" as="button" :class="['text-xs',a.status==='active'?'text-red-500 hover:underline':'text-green-500 hover:underline']">{{ a.status==='active'?'تعليق':'تفعيل' }}</Link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({ stats:Object, recent_agencies:Array });
</script>
