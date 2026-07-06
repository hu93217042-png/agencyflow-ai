<template>
  <AppLayout :title="`فاتورة ${invoice.invoice_number}`">
    <div class="max-w-5xl mx-auto space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
          <Link :href="route('invoices.index')" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
          </Link>
          <div>
            <h1 class="page-title">{{ invoice.invoice_number }}</h1>
            <p class="page-subtitle">{{ invoice.client?.company_name }}</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <span :class="statusBadge(invoice.status)" class="badge text-sm px-3 py-1">{{ statusLabel(invoice.status) }}</span>
          <a :href="route('invoices.pdf', invoice.id)" class="btn-secondary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            تحميل PDF
          </a>
          <Link v-if="invoice.status==='draft'" :href="route('invoices.send', invoice.id)" method="post" as="button" class="btn-success btn-sm">إرسال للعميل</Link>
          <Link v-if="invoice.status==='draft'" :href="route('invoices.edit', invoice.id)" class="btn-primary btn-sm">تعديل</Link>
          <button v-if="['sent','overdue'].includes(invoice.status)" @click="showPayment=true" class="btn-primary btn-sm">تسجيل دفعة</button>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Invoice Details -->
        <div class="lg:col-span-2 space-y-6">
          <div class="card">
            <div class="flex items-start justify-between mb-6">
              <div>
                <h2 class="text-2xl font-bold text-indigo-600">AgencyFlow AI</h2>
                <p class="text-gray-500 text-sm mt-1">{{ invoice.agency?.name }}</p>
              </div>
              <div class="text-left">
                <p class="text-sm text-gray-500">رقم الفاتورة</p>
                <p class="font-mono font-bold text-lg">{{ invoice.invoice_number }}</p>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-6 mb-6 p-4 bg-gray-50 rounded-xl">
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold mb-1">إلى</p>
                <p class="font-semibold text-gray-900">{{ invoice.client?.company_name }}</p>
                <p class="text-sm text-gray-500">{{ invoice.client?.email }}</p>
              </div>
              <div class="text-left">
                <div class="space-y-1">
                  <div class="flex justify-between gap-8"><span class="text-sm text-gray-500">تاريخ الإصدار</span><span class="text-sm font-medium">{{ formatDate(invoice.issue_date) }}</span></div>
                  <div class="flex justify-between gap-8"><span class="text-sm text-gray-500">تاريخ الاستحقاق</span><span :class="['text-sm font-medium', isOverdue?'text-red-500':'']">{{ invoice.due_date ? formatDate(invoice.due_date) : '—' }}</span></div>
                </div>
              </div>
            </div>
            <!-- Items -->
            <table class="w-full">
              <thead><tr class="border-b border-gray-100"><th class="text-right py-2 text-xs font-semibold text-gray-500 uppercase">البند</th><th class="text-center py-2 text-xs font-semibold text-gray-500 uppercase">الكمية</th><th class="text-center py-2 text-xs font-semibold text-gray-500 uppercase">السعر</th><th class="text-left py-2 text-xs font-semibold text-gray-500 uppercase">الإجمالي</th></tr></thead>
              <tbody>
                <tr v-for="item in invoice.items" :key="item.id" class="border-b border-gray-50">
                  <td class="py-3"><p class="font-medium text-gray-900">{{ item.title }}</p><p v-if="item.description" class="text-xs text-gray-400 mt-0.5">{{ item.description }}</p></td>
                  <td class="py-3 text-center text-gray-600">{{ item.quantity }}</td>
                  <td class="py-3 text-center text-gray-600">{{ Number(item.unit_price).toLocaleString() }} {{ invoice.currency }}</td>
                  <td class="py-3 text-left font-semibold text-gray-900">{{ Number(item.total).toLocaleString() }} {{ invoice.currency }}</td>
                </tr>
              </tbody>
            </table>
            <!-- Totals -->
            <div class="flex justify-end mt-4">
              <div class="w-64 space-y-2">
                <div class="flex justify-between text-sm text-gray-600"><span>المجموع الجزئي</span><span>{{ Number(invoice.subtotal).toLocaleString() }} {{ invoice.currency }}</span></div>
                <div v-if="invoice.tax_percent" class="flex justify-between text-sm text-gray-600"><span>ضريبة ({{ invoice.tax_percent }}%)</span><span>{{ Number(invoice.tax_amount).toLocaleString() }} {{ invoice.currency }}</span></div>
                <div v-if="invoice.discount_percent" class="flex justify-between text-sm text-red-500"><span>خصم ({{ invoice.discount_percent }}%)</span><span>-{{ Number(invoice.discount_amount).toLocaleString() }} {{ invoice.currency }}</span></div>
                <div class="flex justify-between font-bold text-lg border-t pt-2"><span>الإجمالي</span><span class="text-indigo-600">{{ Number(invoice.total).toLocaleString() }} {{ invoice.currency }}</span></div>
                <div v-if="invoice.amount_paid" class="flex justify-between text-sm text-green-600"><span>المدفوع</span><span>{{ Number(invoice.amount_paid).toLocaleString() }} {{ invoice.currency }}</span></div>
                <div v-if="invoice.amount_due > 0" class="flex justify-between text-sm font-semibold text-orange-600"><span>المتبقي</span><span>{{ Number(invoice.amount_due).toLocaleString() }} {{ invoice.currency }}</span></div>
              </div>
            </div>
            <div v-if="invoice.notes || invoice.terms" class="grid grid-cols-2 gap-4 mt-6 pt-4 border-t border-gray-100">
              <div v-if="invoice.notes"><p class="text-xs font-semibold text-gray-500 uppercase mb-1">ملاحظات</p><p class="text-sm text-gray-600">{{ invoice.notes }}</p></div>
              <div v-if="invoice.terms"><p class="text-xs font-semibold text-gray-500 uppercase mb-1">شروط الدفع</p><p class="text-sm text-gray-600">{{ invoice.terms }}</p></div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-4">
          <!-- Quick Stats -->
          <div class="card space-y-3">
            <h3 class="font-semibold text-gray-900 border-b pb-2">ملخص الفاتورة</h3>
            <div class="space-y-2 text-sm">
              <div class="flex justify-between"><span class="text-gray-500">الإجمالي</span><span class="font-semibold">{{ Number(invoice.total).toLocaleString() }} {{ invoice.currency }}</span></div>
              <div class="flex justify-between"><span class="text-gray-500">المدفوع</span><span class="font-semibold text-green-600">{{ Number(invoice.amount_paid||0).toLocaleString() }} {{ invoice.currency }}</span></div>
              <div class="flex justify-between border-t pt-2"><span class="text-gray-700 font-medium">المتبقي</span><span class="font-bold text-orange-600">{{ Number(invoice.amount_due||0).toLocaleString() }} {{ invoice.currency }}</span></div>
            </div>
            <div v-if="invoice.project" class="pt-2 border-t">
              <p class="text-xs text-gray-500 mb-1">المشروع</p>
              <Link :href="route('projects.show', invoice.project.id)" class="text-sm text-indigo-600 hover:underline">{{ invoice.project.name }}</Link>
            </div>
          </div>

          <!-- Payments -->
          <div class="card">
            <h3 class="font-semibold text-gray-900 border-b pb-2 mb-3">الدفعات</h3>
            <div v-if="invoice.payments?.length" class="space-y-3">
              <div v-for="p in invoice.payments" :key="p.id" class="flex items-center justify-between text-sm">
                <div>
                  <p class="font-medium text-gray-900">{{ Number(p.amount).toLocaleString() }} {{ invoice.currency }}</p>
                  <p class="text-xs text-gray-400">{{ formatDate(p.paid_at) }} · {{ p.method }}</p>
                </div>
                <span class="badge badge-green text-xs">مدفوع</span>
              </div>
            </div>
            <p v-else class="text-sm text-gray-400 text-center py-4">لا توجد دفعات مسجلة</p>
          </div>

          <!-- Actions -->
          <div class="card space-y-2">
            <h3 class="font-semibold text-gray-900 border-b pb-2 mb-3">إجراءات</h3>
            <Link v-if="invoice.status==='draft'" :href="route('invoices.edit', invoice.id)" class="btn-secondary w-full justify-center">تعديل الفاتورة</Link>
            <Link v-if="invoice.status==='draft'" :href="route('invoices.send', invoice.id)" method="post" as="button" class="btn-success w-full justify-center">إرسال للعميل</Link>
            <button v-if="['sent','overdue','partially_paid'].includes(invoice.status)" @click="showPayment=true" class="btn-primary w-full justify-center">تسجيل دفعة</button>
            <a :href="route('invoices.pdf', invoice.id)" class="btn-secondary w-full justify-center block text-center">تحميل PDF</a>
            <Link :href="route('invoices.destroy', invoice.id)" method="delete" as="button" class="btn-danger w-full justify-center" onclick="return confirm('هل تريد حذف هذه الفاتورة؟')">حذف الفاتورة</Link>
          </div>
        </div>
      </div>
    </div>

    <!-- Payment Modal -->
    <Modal :show="showPayment" @close="showPayment=false" title="تسجيل دفعة">
      <form @submit.prevent="submitPayment" class="space-y-4">
        <div class="form-group"><label class="label">المبلغ *</label><input v-model.number="payForm.amount" type="number" class="input" :max="invoice.amount_due" min="0.01" step="0.01" required /></div>
        <div class="form-group"><label class="label">طريقة الدفع *</label>
          <select v-model="payForm.method" class="input" required>
            <option value="bank_transfer">تحويل بنكي</option>
            <option value="cash">نقدي</option>
            <option value="credit_card">بطاقة ائتمان</option>
            <option value="cheque">شيك</option>
            <option value="paypal">PayPal</option>
            <option value="stripe">Stripe</option>
          </select>
        </div>
        <div class="form-group"><label class="label">تاريخ الدفع *</label><input v-model="payForm.paid_at" type="date" class="input" required /></div>
        <div class="form-group"><label class="label">ملاحظات</label><input v-model="payForm.notes" type="text" class="input" /></div>
        <div class="flex gap-3 justify-end pt-2">
          <button type="button" @click="showPayment=false" class="btn-secondary">إلغاء</button>
          <button type="submit" class="btn-primary">تسجيل الدفعة</button>
        </div>
      </form>
    </Modal>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/UI/Modal.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
const props = defineProps({ invoice: Object });
const showPayment = ref(false);
const payForm = ref({ amount: props.invoice.amount_due, method: 'bank_transfer', paid_at: new Date().toISOString().slice(0,10), notes: '' });
const isOverdue = computed(() => props.invoice.due_date && new Date(props.invoice.due_date) < new Date() && props.invoice.status !== 'paid');
const formatDate = (d) => d ? new Date(d).toLocaleDateString('ar-SA') : '—';
const statusBadge = (s) => ({ draft:'badge-gray', sent:'badge-blue', paid:'badge-green', partially_paid:'badge-yellow', overdue:'badge-red', cancelled:'badge-gray' }[s]||'badge-gray');
const statusLabel = (s) => ({ draft:'مسودة', sent:'مُرسلة', paid:'مدفوعة', partially_paid:'مدفوع جزئياً', overdue:'متأخرة', cancelled:'ملغاة' }[s]||s);
const submitPayment = () => {
  router.post(route('invoices.payment', props.invoice.id), payForm.value, { onSuccess: () => showPayment.value = false });
};
</script>
