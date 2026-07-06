<template>
  <div v-if="links?.length > 3" class="flex items-center justify-between mt-6">
    <p class="text-sm text-gray-500">عرض {{ from }}–{{ to }} من {{ total }} نتيجة</p>
    <div class="flex items-center gap-1">
      <Link v-for="link in links" :key="link.label" :href="link.url||''" :preserve-scroll="true"
        :class="['px-3 py-1.5 text-sm rounded-lg transition-colors',link.active?'bg-indigo-600 text-white':'text-gray-600 hover:bg-gray-100',!link.url?'opacity-40 pointer-events-none':'']"
        v-html="link.label" />
    </div>
  </div>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({ links:Array, from:Number, to:Number, total:Number });
</script>
