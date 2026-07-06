<template>
  <AppLayout title="الاجتماعات">
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">الاجتماعات</h1></div>
        <Link :href="route('meetings.create')" class="btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>اجتماع جديد</Link>
      </div>
      <div class="card p-0 overflow-hidden">
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>العنوان</th><th>المشروع</th><th>التاريخ والوقت</th><th>المنصة</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
              <tr v-for="m in meetings.data" :key="m.id">
                <td class="font-medium text-gray-900">{{ m.title }}</td>
                <td class="text-gray-500 text-sm">{{ m.project?.name||m.client?.company_name||'—' }}</td>
                <td class="text-gray-500 text-sm">{{ new Date(m.starts_at).toLocaleString('ar') }}</td>
                <td><span :class="['badge',m.provider==='zoom'?'badge-blue':m.provider==='google_meet'?'badge-green':'badge-gray']">{{ {none:'بدون منصة',zoom:'Zoom',google_meet:'Google Meet'}[m.provider] }}</span></td>
                <td><span :class="['badge',m.status==='scheduled'?'badge-blue':m.status==='completed'?'badge-green':'badge-red']">{{ {scheduled:'مجدول',completed:'مكتمل',cancelled:'ملغى'}[m.status] }}</span></td>
                <td>
                  <div class="flex gap-2">
                    <Link :href="route('meetings.show',m.id)" class="text-xs text-indigo-600 hover:underline">عرض</Link>
                    <a v-if="m.meeting_url" :href="m.meeting_url" target="_blank" class="text-xs text-green-600 hover:underline">انضم</a>
                  </div>
                </td>
              </tr>
              <tr v-if="!meetings.data?.length"><td colspan="6" class="text-center text-gray-400 py-12">لا توجد اجتماعات</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
defineProps({ meetings:Object });
</script>
