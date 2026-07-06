<template>
  <div class="min-h-screen bg-gray-50" dir="rtl">
    <nav class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 bg-indigo-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/></svg></div>
        <span class="font-bold text-gray-900">بوابة العملاء</span>
      </div>
      <div class="flex items-center gap-4">
        <Link :href="route('client.dashboard')" class="text-sm text-gray-600 hover:text-indigo-600">الرئيسية</Link>
        <Link :href="route('client.projects')" class="text-sm text-gray-600 hover:text-indigo-600">المشاريع</Link>
        <Link :href="route('client.files')" class="text-sm text-gray-600 hover:text-indigo-600">الملفات</Link>
        <Link :href="route('logout')" method="post" as="button" class="btn-secondary btn-sm">خروج</Link>
      </div>
    </nav>
    <div class="max-w-4xl mx-auto px-6 py-8 space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">فواتيري</h1>
        <!-- Summary -->
        <div class="flex gap-4 text-sm">
          <div class="text-center">
            <div class="text-xl font-bold text-red-600">${{ overdueTotal.toLocaleString() }}</div>
            <div class="text-gray-400">متأخر</div>
          </div>
          <div class="text-center">
            <div class="text-xl font-bold text-orange-500">${{ pendingTotal.toLocaleString() }}</div>
            <div class="text-gray-400">معلق</div>
          </div>
          <div class="text-center">
            <div class="text-xl font-bold text-green-600">${{ paidTotal.toLocaleString() }}</div>
            <div class="text-gray-400">مدفوع</div>
          </div>
        </div>
      </div>

      <!-- Overdue Alert -->
      <div v-if="overdueInvoices.length" class="bg-red-50 border border-red-200 rounded-2xl p-4">
        <div class="flex items-start gap-3">
          <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
          <div>
            <p class="text-sm font-semibold text-red-800">{{ overdueInvoices.length }} فاتورة متأخرة السداد</p>
            <p class="text-xs text-red-600 mt-0.5">يرجى التواصل معنا لترتيب الدفع</p>
          </div>
        </div>
      </div>

      <!-- Invoices Table -->
      <div class="card p-0 overflow-hidden">
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>رقم الفاتورة</th><th>التاريخ</th><th>تاريخ الاستحقاق</th><th>المبلغ</th><th>المدفوع</th><th>المتبقي</th><th>الحالة</th><th></th></tr></thead>
            <tbody>
              <tr v-for="inv in invoices" :key="inv.id" :class="inv.status==='overdue' ? 'bg-red-50/30' : ''">
                <td class="font-mono font-medium text-indigo-600">{{ inv.invoice_number }}</td>
                <td class="text-sm text-gray-500">{{ new Date(inv.issue_date).toLocaleDateString('ar-SA') }}</td>
                <td :class="['text-sm', inv.status==='overdue'?'text-red-500 font-medium':'text-gray-500']">{{ inv.due_date ? new Date(inv.due_date).toLocaleDateString('ar-SA') : '—' }}</td>
                <td class="font-semibold text-gray-900">{{ Number(inv.total).toLocaleString() }} {{ inv.currency }}</td>
                <td class="text-green-600 font-medium">{{ Number(inv.amount_paid||0).toLocaleString() }} {{ inv.currency }}</td>
                <td :class="['font-medium', inv.amount_due>0?'text-orange-600':'text-gray-400']">{{ Number(inv.amount_due||0).toLocaleString() }} {{ inv.currency }}</td>
                <td>
                  <span :class="['badge text-xs', inv.status==='paid'?'badge-green':inv.status==='overdue'?'badge-red':inv.status==='sent'?'badge-blue':'badge-gray']">
                    {{ {draft:'مسودة',sent:'مُرسلة',paid:'مدفوعة',partially_paid:'جزئي',overdue:'متأخرة',cancelled:'ملغاة'}[inv.status]||inv.status }}
                  </span>
                </td>
                <td>
                  <a :href="`/invoices/${inv.id}/pdf`" class="text-xs text-indigo-600 hover:underline">تحميل PDF</a>
                </td>
              </tr>
              <tr v-if="!invoices?.length"><td colspan="8" class="text-center text-gray-400 py-12">لا توجد فواتير</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ invoices: Array });
const overdueInvoices = computed(() => props.invoices?.filter(i => i.status === 'overdue') || []);
const overdueTotal = computed(() => overdueInvoices.value.reduce((s, i) => s + Number(i.amount_due || 0), 0));
const pendingTotal = computed(() => props.invoices?.filter(i => i.status === 'sent').reduce((s, i) => s + Number(i.amount_due || 0), 0) || 0);
const paidTotal = computed(() => props.invoices?.filter(i => i.status === 'paid').reduce((s, i) => s + Number(i.total || 0), 0) || 0);
</script>
