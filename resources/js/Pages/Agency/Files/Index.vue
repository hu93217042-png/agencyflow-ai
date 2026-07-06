<template>
  <AppLayout title="مركز الملفات">
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">مركز الملفات</h1></div>
        <div class="flex gap-3">
          <button @click="showCreateFolder=true" class="btn-secondary">مجلد جديد</button>
          <button @click="showUpload=true" class="btn-primary">رفع ملف</button>
        </div>
      </div>
      <!-- Folders -->
      <div v-if="folders.length" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
        <div v-for="f in folders" :key="f.id" class="card-hover text-center cursor-pointer p-4">
          <svg class="w-10 h-10 text-yellow-500 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"/></svg>
          <p class="text-sm font-medium text-gray-700 truncate">{{ f.name }}</p>
        </div>
      </div>
      <!-- Files Grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
        <div v-for="f in files.data" :key="f.id" class="card-hover group relative p-4 text-center">
          <div class="text-4xl mb-2">{{ fileIcon(f.category) }}</div>
          <p class="text-xs font-medium text-gray-700 truncate" :title="f.original_name">{{ f.original_name }}</p>
          <p class="text-xs text-gray-400">{{ f.size_formatted }}</p>
          <div class="absolute inset-0 bg-black/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
            <a :href="route('files.download',f.id)" class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-gray-700 hover:text-indigo-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg></a>
            <Link :href="route('files.destroy',f.id)" method="delete" as="button" class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-gray-700 hover:text-red-600" onclick="return confirm('حذف الملف؟')"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></Link>
          </div>
        </div>
        <div v-if="!files.data?.length && !folders.length" class="col-span-6 card text-center py-16 text-gray-400">
          <svg class="w-12 h-12 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
          <p class="font-medium">لا توجد ملفات</p>
        </div>
      </div>
    </div>
    <!-- Upload Modal -->
    <Modal :show="showUpload" title="رفع ملف" @close="showUpload=false">
      <form @submit.prevent="upload" class="space-y-4">
        <div class="form-group"><label class="label">الملف</label><input ref="fileInput" type="file" class="input" required /></div>
        <div class="flex items-center gap-2"><input v-model="isClientVisible" type="checkbox" class="rounded" id="cv" /><label for="cv" class="text-sm text-gray-700">مرئي للعملاء</label></div>
        <div class="flex gap-3 justify-end"><button type="button" @click="showUpload=false" class="btn-secondary">إلغاء</button><button type="submit" :disabled="uploading" class="btn-primary">{{ uploading?'جارٍ الرفع...':'رفع الملف' }}</button></div>
      </form>
    </Modal>
    <!-- Create Folder Modal -->
    <Modal :show="showCreateFolder" title="مجلد جديد" @close="showCreateFolder=false">
      <form @submit.prevent="createFolder" class="space-y-4">
        <div class="form-group"><label class="label">اسم المجلد</label><input v-model="folderName" type="text" class="input" required placeholder="اسم المجلد..." /></div>
        <div class="flex gap-3 justify-end"><button type="button" @click="showCreateFolder=false" class="btn-secondary">إلغاء</button><button type="submit" class="btn-primary">إنشاء</button></div>
      </form>
    </Modal>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/UI/Modal.vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
defineProps({ folders:Array, files:Object, folderId:[String,Number,null] });
const showUpload = ref(false);
const showCreateFolder = ref(false);
const uploading = ref(false);
const fileInput = ref(null);
const isClientVisible = ref(true);
const folderName = ref('');
const fileIcon = (c) => ({image:'🖼️',document:'📄',video:'🎥',audio:'🎵',archive:'📦',other:'📎'}[c]||'📎');
const upload = async () => {
  uploading.value=true;
  const fd = new FormData();
  fd.append('file',fileInput.value.files[0]);
  fd.append('is_client_visible',isClientVisible.value?1:0);
  await router.post(route('files.upload'),fd);
  uploading.value=false; showUpload.value=false;
};
const createFolder = () => { router.post(route('files.folder'),{name:folderName.value},{onSuccess:()=>{showCreateFolder.value=false;folderName.value='';}}) };
</script>
