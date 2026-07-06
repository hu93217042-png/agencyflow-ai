<template>
  <AppLayout title="الفريق">
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">الفريق</h1><p class="page-subtitle">{{ members.length }} عضو</p></div>
        <Link :href="route('team.create')" class="btn-primary">دعوة عضو جديد</Link>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div v-for="m in members" :key="m.id" class="card-hover">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-100 flex items-center justify-center text-xl font-bold text-indigo-700 flex-shrink-0">{{ m.name.charAt(0) }}</div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between">
                <h3 class="font-semibold text-gray-900 truncate">{{ m.name }}</h3>
                <span :class="['badge text-xs',m.status==='active'?'badge-green':m.status==='invited'?'badge-yellow':'badge-gray']">{{ {active:'نشط',inactive:'غير نشط',invited:'مدعو'}[m.status]||m.status }}</span>
              </div>
              <p class="text-sm text-gray-400">{{ m.job_title||'موظف' }}</p>
              <p class="text-xs text-gray-400 mt-0.5">{{ m.email }}</p>
              <div class="flex items-center gap-4 mt-3 text-xs text-gray-400">
                <span>{{ m.assigned_tasks_count||0 }} مهمة</span>
                <span v-if="m.hourly_rate">${{ m.hourly_rate }}/ساعة</span>
              </div>
              <div class="flex flex-wrap gap-1 mt-2">
                <span v-for="role in m.roles" :key="role.id" class="badge badge-purple text-xs">{{ {employee:'موظف','agency-owner':'مالك الوكالة',client:'عميل'}[role.name]||role.name }}</span>
              </div>
            </div>
          </div>
          <div class="flex gap-2 mt-4 pt-4 border-t border-gray-50">
            <button @click="editMember(m)" class="btn-secondary btn-sm flex-1">تعديل</button>
            <Link v-if="m.id!==$page.props.auth.user.id" :href="route('team.destroy',m.id)" method="delete" as="button" class="btn-danger btn-sm" onclick="return confirm('حذف العضو؟')">حذف</Link>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
defineProps({ members:Array });
</script>
