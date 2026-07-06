<template>
  <AppLayout title="المحادثات">
    <div class="flex h-[calc(100vh-130px)] bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
      <!-- Conversations Sidebar -->
      <div class="w-80 border-e border-gray-100 flex flex-col flex-shrink-0">
        <div class="p-4 border-b border-gray-100">
          <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-gray-900">المحادثات</h2>
            <button @click="showNewChat=true" class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white hover:bg-indigo-700">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </button>
          </div>
          <input v-model="searchConv" type="text" class="input text-sm" placeholder="بحث في المحادثات..." />
        </div>
        <!-- Conversation List -->
        <div class="flex-1 overflow-y-auto divide-y divide-gray-50">
          <button v-for="conv in filteredConversations" :key="conv.id"
            @click="selectConversation(conv)"
            :class="['w-full text-right p-4 hover:bg-gray-50 transition-colors flex items-center gap-3', activeConv?.id===conv.id ? 'bg-indigo-50' : '']">
            <!-- Avatar -->
            <div class="relative flex-shrink-0">
              <div v-if="conv.is_group" class="w-11 h-11 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold">
                {{ conv.name.charAt(0) }}
              </div>
              <div v-else class="w-11 h-11 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                {{ getOtherParticipant(conv)?.name?.charAt(0) || '?' }}
              </div>
              <span v-if="conv.online" class="absolute bottom-0 end-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-900 truncate">{{ conv.is_group ? conv.name : getOtherParticipant(conv)?.name }}</span>
                <span class="text-xs text-gray-400 flex-shrink-0 ms-2">{{ conv.last_message_at ? formatTime(conv.last_message_at) : '' }}</span>
              </div>
              <div class="flex items-center justify-between mt-0.5">
                <p class="text-xs text-gray-500 truncate">{{ conv.last_message?.content || 'لا توجد رسائل' }}</p>
                <span v-if="conv.unread_count" class="w-5 h-5 bg-indigo-600 text-white text-xs rounded-full flex items-center justify-center flex-shrink-0 ms-2">{{ conv.unread_count }}</span>
              </div>
            </div>
          </button>
          <div v-if="!filteredConversations.length" class="p-8 text-center text-gray-400 text-sm">لا توجد محادثات</div>
        </div>
      </div>

      <!-- Chat Area -->
      <div class="flex-1 flex flex-col min-w-0">
        <template v-if="activeConv">
          <!-- Chat Header -->
          <div class="p-4 border-b border-gray-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
              {{ (activeConv.is_group ? activeConv.name : getOtherParticipant(activeConv)?.name)?.charAt(0) }}
            </div>
            <div class="flex-1">
              <h3 class="font-semibold text-gray-900">{{ activeConv.is_group ? activeConv.name : getOtherParticipant(activeConv)?.name }}</h3>
              <p class="text-xs text-gray-400">{{ activeConv.is_group ? activeConv.participants?.length + ' أعضاء' : 'آخر نشاط منذ قليل' }}</p>
            </div>
            <div class="flex gap-2">
              <button class="p-2 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600" title="بحث">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
              </button>
            </div>
          </div>

          <!-- Messages -->
          <div class="flex-1 overflow-y-auto p-4 space-y-4" ref="messagesContainer">
            <template v-for="(msgs, date) in groupedMessages" :key="date">
              <div class="text-center">
                <span class="text-xs text-gray-400 bg-gray-100 px-3 py-1 rounded-full">{{ date }}</span>
              </div>
              <div v-for="msg in msgs" :key="msg.id" :class="['flex gap-3', msg.sender_id === currentUserId ? 'flex-row-reverse' : '']">
                <div v-if="msg.sender_id !== currentUserId" class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700 flex-shrink-0">
                  {{ msg.sender?.name?.charAt(0) }}
                </div>
                <div :class="['max-w-xs lg:max-w-md', msg.sender_id === currentUserId ? 'items-end' : 'items-start', 'flex flex-col']">
                  <span v-if="msg.sender_id !== currentUserId && activeConv.is_group" class="text-xs text-gray-500 mb-1">{{ msg.sender?.name }}</span>
                  <!-- File attachment -->
                  <div v-if="msg.attachment" class="mb-2">
                    <div class="flex items-center gap-2 p-3 bg-white border border-gray-200 rounded-xl">
                      <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                      <div>
                        <p class="text-sm font-medium text-gray-900">{{ msg.attachment.name }}</p>
                        <p class="text-xs text-gray-400">{{ msg.attachment.size }}</p>
                      </div>
                      <a :href="msg.attachment.url" download class="text-indigo-600 hover:text-indigo-800 ms-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                      </a>
                    </div>
                  </div>
                  <div v-if="msg.content" :class="['px-4 py-2.5 rounded-2xl text-sm', msg.sender_id === currentUserId ? 'bg-indigo-600 text-white rounded-bl-sm' : 'bg-gray-100 text-gray-900 rounded-br-sm']">
                    {{ msg.content }}
                  </div>
                  <span class="text-xs text-gray-400 mt-1">{{ formatTime(msg.created_at) }}</span>
                </div>
              </div>
            </template>
            <div v-if="!messages.length" class="flex flex-col items-center justify-center h-full text-gray-400 py-16">
              <div class="text-5xl mb-4">💬</div>
              <p class="text-sm">لا توجد رسائل بعد. ابدأ المحادثة!</p>
            </div>
          </div>

          <!-- Message Input -->
          <div class="p-4 border-t border-gray-100">
            <div v-if="replyTo" class="flex items-center gap-2 p-2 bg-indigo-50 rounded-lg mb-2">
              <div class="w-0.5 h-8 bg-indigo-500 rounded"></div>
              <div class="flex-1 min-w-0">
                <span class="text-xs font-medium text-indigo-600">{{ replyTo.sender?.name }}</span>
                <p class="text-xs text-gray-600 truncate">{{ replyTo.content }}</p>
              </div>
              <button @click="replyTo=null" class="text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>
            <div class="flex items-end gap-3">
              <label class="p-2 text-gray-400 hover:text-indigo-600 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                <input type="file" class="sr-only" @change="attachFile" />
              </label>
              <div class="flex-1">
                <textarea v-model="newMessage" @keydown.enter.exact.prevent="sendMessage"
                  rows="1" class="input resize-none" placeholder="اكتب رسالتك... (Enter للإرسال)"></textarea>
              </div>
              <button @click="sendMessage" :disabled="!newMessage.trim() && !attachedFile" class="p-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 disabled:opacity-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
              </button>
            </div>
          </div>
        </template>

        <!-- No conversation selected -->
        <div v-else class="flex-1 flex flex-col items-center justify-center text-gray-400">
          <div class="text-6xl mb-4">💬</div>
          <h3 class="text-lg font-semibold text-gray-700 mb-2">اختر محادثة</h3>
          <p class="text-sm text-center max-w-xs">اختر محادثة من القائمة أو ابدأ محادثة جديدة مع أحد أعضاء فريقك</p>
          <button @click="showNewChat=true" class="btn-primary mt-6">بدء محادثة جديدة</button>
        </div>
      </div>
    </div>

    <!-- New Conversation Modal -->
    <Modal :show="showNewChat" @close="showNewChat=false" title="محادثة جديدة">
      <div class="space-y-4">
        <div class="flex gap-3 mb-4">
          <button @click="chatType='direct'" :class="['flex-1 py-2 rounded-xl text-sm font-medium border-2 transition-colors', chatType==='direct' ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-gray-200 text-gray-600']">محادثة فردية</button>
          <button @click="chatType='group'" :class="['flex-1 py-2 rounded-xl text-sm font-medium border-2 transition-colors', chatType==='group' ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-gray-200 text-gray-600']">مجموعة</button>
        </div>
        <div v-if="chatType==='group'" class="form-group">
          <label class="label">اسم المجموعة</label>
          <input v-model="newGroupName" type="text" class="input" placeholder="مثال: فريق التصميم" />
        </div>
        <div class="form-group">
          <label class="label">{{ chatType==='direct' ? 'اختر عضواً' : 'اختر الأعضاء' }}</label>
          <div class="space-y-2 max-h-48 overflow-y-auto">
            <label v-for="u in users" :key="u.id" :class="['flex items-center gap-3 p-3 border-2 rounded-xl cursor-pointer transition-colors', (chatType==='direct' ? selectedUser===u.id : selectedUsers.includes(u.id)) ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-gray-300']">
              <input v-if="chatType==='group'" type="checkbox" :value="u.id" v-model="selectedUsers" class="sr-only" />
              <input v-else type="radio" :value="u.id" v-model="selectedUser" class="sr-only" />
              <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-sm font-bold text-indigo-700">{{ u.name.charAt(0) }}</div>
              <div>
                <p class="text-sm font-medium text-gray-900">{{ u.name }}</p>
                <p class="text-xs text-gray-400">{{ u.job_title || u.email }}</p>
              </div>
            </label>
          </div>
        </div>
        <div class="flex gap-3 justify-end pt-2">
          <button @click="showNewChat=false" class="btn-secondary">إلغاء</button>
          <button @click="startConversation" :disabled="chatType==='direct' ? !selectedUser : selectedUsers.length<2" class="btn-primary disabled:opacity-50">بدء المحادثة</button>
        </div>
      </div>
    </Modal>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/UI/Modal.vue';
import { ref, computed, nextTick, onMounted, onUnmounted } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({ conversations: Array, users: Array });
const page = usePage();
const currentUserId = computed(() => page.props.auth?.user?.id);

const activeConv = ref(null);
const messages = ref([]);
const newMessage = ref('');
const searchConv = ref('');
const showNewChat = ref(false);
const chatType = ref('direct');
const selectedUser = ref(null);
const selectedUsers = ref([]);
const newGroupName = ref('');
const replyTo = ref(null);
const attachedFile = ref(null);
const messagesContainer = ref(null);
let pollingInterval = null;

const filteredConversations = computed(() =>
  (props.conversations || []).filter(c =>
    (c.is_group ? c.name : getOtherParticipant(c)?.name || '').toLowerCase().includes(searchConv.value.toLowerCase())
  )
);

const groupedMessages = computed(() => {
  const groups = {};
  messages.value.forEach(msg => {
    const date = new Date(msg.created_at).toLocaleDateString('ar-SA');
    if (!groups[date]) groups[date] = [];
    groups[date].push(msg);
  });
  return groups;
});

const getOtherParticipant = (conv) =>
  conv.participants?.find(p => p.id !== currentUserId.value);

const formatTime = (d) => {
  if (!d) return '';
  const date = new Date(d);
  const now = new Date();
  const diff = now - date;
  if (diff < 60000) return 'الآن';
  if (diff < 3600000) return Math.floor(diff / 60000) + 'د';
  if (date.toDateString() === now.toDateString()) return date.toLocaleTimeString('ar', { hour: '2-digit', minute: '2-digit' });
  return date.toLocaleDateString('ar-SA', { month: 'short', day: 'numeric' });
};

const selectConversation = async (conv) => {
  activeConv.value = conv;
  await loadMessages();
  await nextTick();
  scrollToBottom();
};

const loadMessages = async () => {
  if (!activeConv.value) return;
  try {
    const r = await axios.get(`/chat/${activeConv.value.id}/messages`);
    messages.value = r.data.messages || [];
  } catch (e) { messages.value = []; }
};

const scrollToBottom = () => {
  if (messagesContainer.value) messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
};

const sendMessage = async () => {
  if (!newMessage.value.trim() && !attachedFile.value) return;
  const content = newMessage.value;
  newMessage.value = '';
  const fd = new FormData();
  fd.append('content', content);
  if (attachedFile.value) fd.append('file', attachedFile.value);
  if (replyTo.value) fd.append('reply_to', replyTo.value.id);
  attachedFile.value = null;
  replyTo.value = null;
  try {
    await axios.post(`/chat/${activeConv.value.id}/messages`, fd);
    await loadMessages();
    await nextTick();
    scrollToBottom();
  } catch (e) { console.error(e); }
};

const attachFile = (e) => { attachedFile.value = e.target.files[0]; };

const startConversation = () => {
  const payload = chatType.value === 'direct'
    ? { user_id: selectedUser.value, type: 'direct' }
    : { user_ids: selectedUsers.value, name: newGroupName.value, type: 'group' };
  router.post('/chat/conversations', payload, {
    onSuccess: () => { showNewChat.value = false; selectedUser.value = null; selectedUsers.value = []; newGroupName.value = ''; }
  });
};

onMounted(() => {
  pollingInterval = setInterval(async () => {
    if (activeConv.value) await loadMessages();
  }, 5000);
});
onUnmounted(() => clearInterval(pollingInterval));
</script>
