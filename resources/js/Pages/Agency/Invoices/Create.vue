<template>
  <AppLayout title="فاتورة جديدة">
    <div class="max-w-4xl mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link :href="route('invoices.index')" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></Link>
        <h1 class="page-title">إنشاء فاتورة جديدة</h1>
        <span class="badge badge-gray font-mono">{{ invoice_number }}</span>
      </div>
      <form @submit.prevent="submit" class="space-y-6">
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">بيانات الفاتورة</h2>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group"><label class="label">العميل *</label><select v-model="form.client_id" class="input" required :class="{'border-red-500':form.errors.client_id}"><option value="">اختر عميلاً</option><option v-for="c in clients" :key="c.id" :value="c.id">{{ c.company_name }}</option></select></div>
            <div class="form-group"><label class="label">المشروع</label><select v-model="form.project_id" class="input"><option value="">اختر مشروعاً (اختياري)</option><option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option></select></div>
            <div class="form-group"><label class="label">تاريخ الإصدار *</label><input v-model="form.issue_date" type="date" class="input" required /></div>
            <div class="form-group"><label class="label">تاريخ الاستحقاق</label><input v-model="form.due_date" type="date" class="input" /></div>
            <div class="form-group"><label class="label">العملة</label><select v-model="form.currency" class="input"><option value="USD">USD</option><option value="SAR">SAR</option><option value="AED">AED</option><option value="KWD">KWD</option></select></div>
          </div>
        </div>
        <!-- Items -->
        <div class="card space-y-4">
          <div class="flex items-center justify-between border-b pb-3">
            <h2 class="font-semibold text-gray-900">بنود الفاتورة</h2>
            <button type="button" @click="addItem" class="btn-secondary btn-sm">+ إضافة بند</button>
          </div>
          <div class="space-y-3">
            <div v-for="(item,i) in form.items" :key="i" class="grid grid-cols-12 gap-3 items-start p-3 bg-gray-50 rounded-xl">
              <div class="col-span-5"><input v-model="item.title" type="text" class="input" placeholder="اسم البند *" required /></div>
              <div class="col-span-2"><input v-model.number="item.quantity" @input="calcItem(i)" type="number" class="input" placeholder="الكمية" min="0.01" step="0.01" /></div>
              <div class="col-span-2"><input v-model.number="item.unit_price" @input="calcItem(i)" type="number" class="input" placeholder="السعر" min="0" step="0.01" /></div>
              <div class="col-span-2"><input :value="(item.quantity*item.unit_price).toFixed(2)" type="text" class="input bg-gray-100" readonly /></div>
              <div class="col-span-1 flex justify-center pt-2"><button type="button" @click="removeItem(i)" class="text-red-400 hover:text-red-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
            </div>
            <p v-if="form.errors.items" class="text-red-500 text-xs">{{ form.errors.items }}</p>
          </div>
          <!-- Totals -->
          <div class="flex justify-end">
            <div class="w-72 space-y-2 bg-gray-50 rounded-xl p-4">
              <div class="grid grid-cols-2 gap-4 border-b pb-2">
                <div class="form-group"><label class="label">الضريبة %</label><input v-model.number="form.tax_percent" type="number" class="input" min="0" max="100" step="0.5" /></div>
                <div class="form-group"><label class="label">الخصم %</label><input v-model.number="form.discount_percent" type="number" class="input" min="0" max="100" step="0.5" /></div>
              </div>
              <div class="flex justify-between text-sm text-gray-600"><span>المجموع الجزئي</span><span>{{ subtotal.toFixed(2) }} {{ form.currency }}</span></div>
              <div v-if="form.tax_percent" class="flex justify-between text-sm text-gray-600"><span>الضريبة ({{ form.tax_percent }}%)</span><span>{{ (subtotal*form.tax_percent/100).toFixed(2) }} {{ form.currency }}</span></div>
              <div v-if="form.discount_percent" class="flex justify-between text-sm text-red-500"><span>الخصم ({{ form.discount_percent }}%)</span><span>-{{ (subtotal*form.discount_percent/100).toFixed(2) }} {{ form.currency }}</span></div>
              <div class="flex justify-between font-bold text-lg border-t pt-2"><span>الإجمالي</span><span class="text-indigo-600">{{ total.toFixed(2) }} {{ form.currency }}</span></div>
            </div>
          </div>
        </div>
        <div class="card space-y-4">
          <h2 class="font-semibold text-gray-900 border-b pb-3">ملاحظات وشروط</h2>
          <div class="grid grid-cols-2 gap-4">
            <div class="form-group"><label class="label">ملاحظات</label><textarea v-model="form.notes" rows="3" class="input" placeholder="ملاحظات للعميل..."></textarea></div>
            <div class="form-group"><label class="label">الشروط والأحكام</label><textarea v-model="form.terms" rows="3" class="input" placeholder="شروط الدفع والتسليم..."></textarea></div>
          </div>
        </div>
        <div class="flex gap-3 justify-end">
          <Link :href="route('invoices.index')" class="btn-secondary">إلغاء</Link>
          <button type="submit" :disabled="form.processing" class="btn-primary">{{ form.processing ? 'جارٍ الإنشاء...' : 'إنشاء الفاتورة' }}</button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ clients:Array, projects:Array, invoice_number:String });
const form = useForm({ client_id:'', project_id:'', issue_date:new Date().toISOString().slice(0,10), due_date:'', currency:'USD', tax_percent:0, discount_percent:0, notes:'', terms:'', items:[{title:'',description:'',quantity:1,unit_price:0}] });
const subtotal = computed(() => form.items.reduce((s,i) => s + (i.quantity*i.unit_price), 0));
const total = computed(() => {
  const tax = subtotal.value * (form.tax_percent/100);
  const disc = subtotal.value * (form.discount_percent/100);
  return subtotal.value + tax - disc;
});
const addItem = () => form.items.push({title:'',description:'',quantity:1,unit_price:0});
const removeItem = (i) => { if(form.items.length > 1) form.items.splice(i,1); };
const calcItem = (i) => { form.items[i].total = form.items[i].quantity * form.items[i].unit_price; };
const submit = () => form.post(route('invoices.store'));
</script>
