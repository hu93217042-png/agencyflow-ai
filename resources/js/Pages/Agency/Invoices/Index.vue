<template>
  <AppLayout title="الفواتير">
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div><h1 class="page-title">الفواتير</h1></div>
        <Link :href="route('invoices.create')" class="btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>فاتورة جديدة</Link>
      </div>
      <!-- Summary -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="card text-center"><div class="text-2xl font-bold text-gray-900">${{ Number(summary.total||0).toLocaleString() }}</div><div class="text-sm text-gray-500 mt-1">الإجمالي</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-green-600">${{ Number(summary.paid||0).toLocaleString() }}</div><div class="text-sm text-gray-500 mt-1">المدفوع</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-blue-600">${{ Number(summary.pending||0).toLocaleString() }}</div><div class="text-sm text-gray-500 mt-1">معلق</div></div>
        <div class="card text-center"><div class="text-2xl font-bold text-red-600">${{ Number(summary.overdue||0).toLocaleString() }}</div><div class="text-sm text-gray-500 mt-1">متأخر</div></div>
      </div>
      <!-- Filters -->
      <div class="flex gap-3">
        <select v-model="filterStatus" @change="doFilter" class="input w-auto"><option value="">جميع الحالات</option><option value="draft">مسودة</option><option value="sent">مُرسلة</option><option value="paid">مدفوعة</option><option value="overdue">متأخرة</option></select>
        <select v-model="filterClient" @change="doFilter" class="input w-auto"><option value="">جميع العملاء</option><option v-for="c in clients" :key="c.id" :value="c.id">{{ c.company_name }}</option></select>
      </div>
      <!-- Table -->
      <div class="card p-0 overflow-hidden">
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>رقم الفاتورة</th><th>العميل</th><th>تاريخ الإصدار</th><th>الاستحقاق</th><th>المبلغ</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
              <tr v-for="inv in invoices.data" :key="inv.id">
                <td><Link :href="route('invoices.show',inv.id)" class="font-mono font-medium text-indigo-600 hover:underline">{{ inv.invoice_number }}</Link></td>
                <td class="font-medium text-gray-900">{{ inv.client?.company_name }}</td>
                <td class="text-gray-500 text-sm">{{ new Date(inv.issue_date).toLocaleDateString('ar') }}</td>
                <td :class="['text-sm',isOverdue(inv)?'text-red-500 font-medium':'text-gray-500']">{{ inv.due_date ? new Date(inv.due_date).toLocaleDateString('ar') : '—' }}</td>
                <td class="font-semibold text-gray-900">{{ Number(inv.total).toLocaleString() }} {{ inv.currency }}</td>
                <td><span :class="statusBadge(inv.status)" class="badge">{{ statusLabel(inv.status) }}</span></td>
                <td>
                  <div class="flex items-center gap-2">
                    <Link :href="route('invoices.show',inv.id)" class="text-xs text-gray-400 hover:text-indigo-600">عرض</Link>
                    <Link v-if="inv.status==='draft'" :href="route('invoices.edit',inv.id)" class="text-xs text-gray-400 hover:text-blue-600">تعديل</Link>
                    <Link v-if="inv.status==='draft'" :href="route('invoices.send',inv.id)" method="post" as="button" class="text-xs text-gray-400 hover:text-green-600">إرسال</Link>
                    <a :href="route('invoices.pdf',inv.id)" class="text-xs text-gray-400 hover:text-red-600">PDF</a>
                  </div>
                </td>
              </tr>
              <tr v-if="!invoices.data?.length"><td colspan="7" class="text-center text-gray-400 py-12">لا توجد فواتير</td></tr>
            </tbody>
          </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-50">
          <Pagination :links="invoices.links" :from="invoices.from" :to="invoices.to" :total="invoices.total" />
        </div>
      </div>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/UI/Pagination.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
const props = defineProps({ invoices:Object, summary:Object, clients:Array });
const filterStatus = ref('');
const filterClient = ref('');
const doFilter = () => router.get(route('invoices.index'),{status:filterStatus.value,client_id:filterClient.value},{preserveState:true,replace:true});
const isOverdue = (inv) => inv.due_date && new Date(inv.due_date)<new Date() && inv.status!=='paid';
const statusBadge=(s)=>({draft:'badge-gray',sent:'badge-blue',paid:'badge-green',partially_paid:'badge-yellow',overdue:'badge-red',cancelled:'badge-gray'}[s]||'badge-gray');
const statusLabel=(s)=>({draft:'مسودة',sent:'مُرسلة',paid:'مدفوعة',partially_paid:'جزئي',overdue:'متأخرة',cancelled:'ملغاة'}[s]||s);
</script>
