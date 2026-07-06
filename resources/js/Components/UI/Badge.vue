<template>
  <span :class="['badge', colorClass]"><slot /></span>
</template>
<script setup>
import { computed } from 'vue';
const props = defineProps({ color:{ type:String, default:'gray' } });
const colorClass = computed(()=>({blue:'badge-blue',green:'badge-green',yellow:'badge-yellow',red:'badge-red',gray:'badge-gray',purple:'badge-purple',indigo:'badge bg-indigo-100 text-indigo-800'}[props.color]||'badge-gray'));
</script>
