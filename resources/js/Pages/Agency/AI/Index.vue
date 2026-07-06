<template>
  <AppLayout title="مساعد الذكاء الاصطناعي">
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">مساعد الذكاء الاصطناعي</h1><p class="page-subtitle">مدعوم بـ Google Gemini (مجاني)</p></div>
        <div v-if="$page.props.ai_quota" class="card flex items-center gap-3 py-2 px-4">
          <div class="text-sm"><span class="font-semibold text-indigo-600">{{ $page.props.ai_quota.used }}</span><span class="text-gray-400"> / {{ $page.props.ai_quota.limit||'∞' }}</span></div>
          <div class="text-xs text-gray-400">رصيد هذا الشهر</div>
        </div>
      </div>
      <!-- Feature Cards -->
      <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        <button v-for="f in features" :key="f.key" @click="activeFeature=f.key" :class="['card-hover text-start transition-all border-2',activeFeature===f.key?'border-indigo-500 bg-indigo-50':'border-transparent']">
          <div :class="['w-10 h-10 rounded-xl flex items-center justify-center mb-3',f.bg]"><span class="text-2xl">{{ f.icon }}</span></div>
          <h3 class="font-semibold text-gray-900 text-sm">{{ f.label }}</h3>
          <p class="text-xs text-gray-400 mt-1">{{ f.desc }}</p>
        </button>
      </div>
      <!-- Chat / Feature Panel -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Input Panel -->
        <div class="card space-y-4">
          <h3 class="font-semibold text-gray-900">{{ currentFeature?.label }}</h3>
          <div class="space-y-3">
            <div v-for="field in currentFeature?.fields||[]" :key="field.key" class="form-group">
              <label class="label">{{ field.label }}</label>
              <textarea v-if="field.type==='textarea'" v-model="inputs[field.key]" :rows="field.rows||3" class="input" :placeholder="field.placeholder"></textarea>
              <input v-else v-model="inputs[field.key]" :type="field.type||'text'" class="input" :placeholder="field.placeholder" />
            </div>
          </div>
          <button @click="runFeature" :disabled="loading" class="btn-primary w-full py-3">
            <svg v-if="loading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            {{ loading ? 'يعمل الذكاء الاصطناعي...' : '🚀 تشغيل' }}
          </button>
        </div>
        <!-- Output Panel -->
        <div class="card">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900">النتيجة</h3>
            <button v-if="output" @click="copyOutput" class="btn-secondary btn-sm">نسخ</button>
          </div>
          <div v-if="output" class="bg-gray-50 rounded-xl p-4 text-sm text-gray-700 whitespace-pre-wrap leading-relaxed max-h-96 overflow-y-auto font-mono">{{ output }}</div>
          <div v-else class="flex flex-col items-center justify-center h-48 text-gray-300">
            <svg class="w-16 h-16 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
            <p class="text-sm">اختر ميزة وأدخل البيانات المطلوبة</p>
          </div>
          <p v-if="error" class="mt-3 text-sm text-red-500 bg-red-50 p-3 rounded-lg">{{ error }}</p>
        </div>
      </div>
      <!-- Chat Mode -->
      <div v-if="activeFeature==='chat'" class="card">
        <h3 class="font-semibold text-gray-900 mb-4">محادثة مباشرة</h3>
        <div class="bg-gray-50 rounded-xl p-4 h-64 overflow-y-auto space-y-3 mb-4" ref="chatBox">
          <div v-for="(m,i) in chatHistory" :key="i" :class="['flex gap-3',m.role==='user'?'flex-row-reverse':'']">
            <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-sm flex-shrink-0',m.role==='user'?'bg-indigo-600 text-white':'bg-white border border-gray-200']">{{ m.role==='user'?'أنت':'🤖' }}</div>
            <div :class="['max-w-xs lg:max-w-md px-4 py-2 rounded-2xl text-sm',m.role==='user'?'bg-indigo-600 text-white':'bg-white border border-gray-200 text-gray-700']">{{ m.content }}</div>
          </div>
          <div v-if="chatLoading" class="flex gap-3"><div class="w-8 h-8 rounded-full bg-white border flex items-center justify-center">🤖</div><div class="bg-white border rounded-2xl px-4 py-2 text-sm text-gray-400 animate-pulse">يفكر...</div></div>
        </div>
        <div class="flex gap-3">
          <input v-model="chatInput" @keyup.enter="sendChat" type="text" class="input flex-1" placeholder="اسأل عن أي شيء يتعلق بعملك..." />
          <button @click="sendChat" :disabled="chatLoading||!chatInput" class="btn-primary px-5">إرسال</button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed, nextTick, watch } from 'vue';
import axios from 'axios';
const activeFeature = ref('chat');
const inputs = ref({});
const output = ref('');
const error = ref('');
const loading = ref(false);
const chatInput = ref('');
const chatHistory = ref([]);
const chatLoading = ref(false);
const chatBox = ref(null);
watch(activeFeature, () => { inputs.value = {}; output.value = ''; error.value = ''; });
const features = [
  {key:'chat',label:'محادثة ذكية',desc:'تحدث مع الذكاء الاصطناعي',icon:'💬',bg:'bg-blue-50',fields:[{key:'message',label:'رسالتك',type:'textarea',placeholder:'اسألني أي شيء...'}]},
  {key:'tasks',label:'توليد مهام',desc:'أنشئ قائمة مهام من وصف المشروع',icon:'✅',bg:'bg-green-50',fields:[{key:'description',label:'وصف المشروع (20 حرف على الأقل)',type:'textarea',rows:4,placeholder:'اصف المشروع بالتفصيل: نوعه، أهدافه، والمطلوب إنجازه...'}]},
  {key:'quote',label:'كتابة عرض سعر',desc:'اكتب عرض سعر احترافي',icon:'📄',bg:'bg-yellow-50',fields:[{key:'service_description',label:'وصف الخدمة (20 حرف على الأقل)',type:'textarea',rows:3,placeholder:'اوصف الخدمة المطلوبة بالتفصيل...'},{key:'budget',label:'الميزانية التقريبية',type:'number',placeholder:'5000'}]},
  {key:'email',label:'كتابة بريد',desc:'اكتب رسالة بريد إلكتروني',icon:'📧',bg:'bg-purple-50',fields:[{key:'purpose',label:'الغرض من الرسالة',type:'text',placeholder:'متابعة عرض سعر للعميل...'},{key:'context',label:'السياق (اختياري)',type:'textarea',rows:2,placeholder:'معلومات إضافية...'}]},
  {key:'contract',label:'كتابة عقد',desc:'اكتب عقد عمل احترافي',icon:'📋',bg:'bg-red-50',fields:[{key:'service_description',label:'وصف الخدمة (20 حرف على الأقل)',type:'textarea',rows:3,placeholder:'تفاصيل الخدمة بشكل واضح...'},{key:'value',label:'قيمة العقد',type:'number',placeholder:'10000'},{key:'duration',label:'مدة العقد',type:'text',placeholder:'3 أشهر'}]},
  {key:'content',label:'محتوى تسويقي',desc:'أنشئ محتوى تسويقياً',icon:'✨',bg:'bg-indigo-50',fields:[{key:'type',label:'نوع المحتوى',type:'text',placeholder:'منشور إنستقرام'},{key:'description',label:'الموضوع (10 أحرف على الأقل)',type:'textarea',rows:2,placeholder:'عرض خاص على خدمات التصميم...'}]},
];
const currentFeature = computed(() => features.find(f=>f.key===activeFeature.value));
const endpoints = {chat:'/ai/chat',tasks:'/ai/tasks/generate',quote:'/ai/quote',email:'/ai/email',contract:'/ai/contract',content:'/ai/content'};
const runFeature = async () => {
  if (activeFeature.value==='chat') {
    if (inputs.value.message?.trim()) {
      chatInput.value = inputs.value.message;
      inputs.value.message = '';
      sendChat();
    }
    return;
  }
  loading.value=true; error.value=''; output.value='';
  try {
    const r = await axios.post(endpoints[activeFeature.value], inputs.value);
    if (activeFeature.value==='tasks' && Array.isArray(r.data.tasks)) {
      output.value = r.data.tasks.map((t,i) => {
        const hours = t.estimated_hours ? ` — ${t.estimated_hours} ساعة تقريباً` : '';
        const priority = t.priority ? ` [${t.priority}]` : '';
        return `${i+1}. ${t.title}${priority}${hours}${t.description ? '\n   ' + t.description : ''}`;
      }).join('\n\n');
    } else {
      output.value = r.data.content || JSON.stringify(r.data, null, 2);
    }
  } catch(e) {
    if (e.response?.status === 422 && e.response?.data?.errors) {
      error.value = Object.values(e.response.data.errors).flat().join(' — ');
    } else {
      error.value = e.response?.data?.error || e.response?.data?.message || 'حدث خطأ في الاتصال بالذكاء الاصطناعي';
    }
  }
  finally { loading.value=false; }
};
const sendChat = async () => {
  if (!chatInput.value.trim()) return;
  const msg = chatInput.value; chatInput.value='';
  chatHistory.value.push({role:'user',content:msg});
  chatLoading.value=true;
  try {
    const r = await axios.post('/ai/chat',{message:msg});
    chatHistory.value.push({role:'assistant',content:r.data.response});
    await nextTick(); chatBox.value?.scrollTo(0,chatBox.value.scrollHeight);
  } catch(e) { chatHistory.value.push({role:'assistant',content:e.response?.data?.error || e.response?.data?.message || 'عذراً، حدث خطأ: ' + (e.message || 'غير معروف')}); }
  finally { chatLoading.value=false; }
};
const copyOutput = () => { navigator.clipboard.writeText(output.value); };
</script>
