<template>
  <AppLayout title="الإشعارات">
    <div class="max-w-2xl mx-auto space-y-4">
      <div class="flex items-center justify-between">
        <h1 class="page-title">الإشعارات</h1>
        <Link :href="route('notifications.read-all')" method="post" as="button" class="btn-secondary btn-sm">تحديد الكل كمقروء</Link>
      </div>
      <div class="space-y-2">
        <div v-for="n in notifications.data" :key="n.id" :class="['bg-white rounded-2xl border p-4 flex items-start gap-4',!n.read_at?'border-indigo-200 bg-indigo-50':'border-gray-100']">
          <div :class="['w-2.5 h-2.5 rounded-full mt-1.5 flex-shrink-0',!n.read_at?'bg-indigo-500':'bg-gray-300']"></div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-gray-900">{{ n.data?.title }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ n.created_at }}</p>
          </div>
          <Link v-if="!n.read_at" :href="route('notifications.read',n.id)" method="post" as="button" class="text-xs text-indigo-600 hover:underline mt-1">قراءة</Link>
        </div>
        <div v-if="!notifications.data?.length" class="bg-white rounded-2xl border border-gray-100 text-center py-16 text-gray-400">لا توجد إشعارات</div>
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
defineProps({ notifications:Object });
</script>
