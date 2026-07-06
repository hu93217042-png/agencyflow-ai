<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 13px; color: #1f2937; background: #fff; }
  .container { max-width: 800px; margin: 0 auto; padding: 40px; }
  .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; padding-bottom: 24px; border-bottom: 3px solid #6366f1; }
  .agency-name { font-size: 24px; font-weight: 800; color: #6366f1; }
  .agency-info { font-size: 12px; color: #6b7280; margin-top: 4px; }
  .invoice-title { text-align: left; }
  .invoice-title h1 { font-size: 32px; font-weight: 800; color: #1f2937; }
  .invoice-number { font-size: 14px; color: #6b7280; margin-top: 4px; }
  .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
  .badge-paid { background: #dcfce7; color: #16a34a; }
  .badge-sent { background: #dbeafe; color: #2563eb; }
  .badge-overdue { background: #fee2e2; color: #dc2626; }
  .badge-draft { background: #f3f4f6; color: #6b7280; }
  .parties { display: flex; gap: 40px; margin-bottom: 40px; }
  .party { flex: 1; }
  .party-label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #6b7280; letter-spacing: 1px; margin-bottom: 8px; }
  .party-name { font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 4px; }
  .party-info { font-size: 12px; color: #6b7280; line-height: 1.6; }
  .dates { display: flex; gap: 24px; margin-bottom: 32px; }
  .date-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px 20px; }
  .date-label { font-size: 11px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; }
  .date-value { font-size: 14px; font-weight: 600; color: #111827; margin-top: 2px; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
  thead th { background: #f3f4f6; padding: 12px 16px; text-align: right; font-size: 12px; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: 0.5px; }
  tbody td { padding: 12px 16px; border-bottom: 1px solid #f3f4f6; font-size: 13px; }
  tbody tr:hover td { background: #fafafa; }
  .text-left { text-align: left; }
  .totals { display: flex; justify-content: flex-end; margin-bottom: 32px; }
  .totals-box { width: 280px; }
  .total-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f3f4f6; font-size: 13px; }
  .total-row.grand { font-size: 16px; font-weight: 800; color: #6366f1; border-top: 2px solid #6366f1; border-bottom: none; padding-top: 12px; margin-top: 4px; }
  .payments { margin-bottom: 32px; }
  .payments h3 { font-size: 14px; font-weight: 700; margin-bottom: 12px; color: #374151; }
  .notes { background: #f9fafb; border-right: 4px solid #6366f1; padding: 16px; border-radius: 8px; margin-bottom: 24px; }
  .notes h3 { font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 8px; }
  .notes p { font-size: 12px; color: #6b7280; line-height: 1.6; }
  .footer { text-align: center; padding-top: 24px; border-top: 1px solid #e5e7eb; font-size: 11px; color: #9ca3af; }
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <div>
      <div class="agency-name">{{ $invoice->agency->name }}</div>
      <div class="agency-info">{{ $invoice->agency->email }}<br>{{ $invoice->agency->phone }}</div>
    </div>
    <div class="invoice-title">
      <h1>فاتورة</h1>
      <div class="invoice-number">{{ $invoice->invoice_number }}</div>
      <span class="badge badge-{{ $invoice->status }}">{{ match($invoice->status){'draft'=>'مسودة','sent'=>'مُرسلة','paid'=>'مدفوعة','partially_paid'=>'مدفوعة جزئياً','overdue'=>'متأخرة','cancelled'=>'ملغاة',default=>$invoice->status} }}</span>
    </div>
  </div>
  <div class="parties">
    <div class="party">
      <div class="party-label">من</div>
      <div class="party-name">{{ $invoice->agency->name }}</div>
      <div class="party-info">{{ $invoice->agency->email }}<br>{{ $invoice->agency->address }}</div>
    </div>
    <div class="party">
      <div class="party-label">إلى</div>
      <div class="party-name">{{ $invoice->client->company_name }}</div>
      <div class="party-info">{{ $invoice->client->email }}<br>{{ $invoice->client->phone }}</div>
    </div>
  </div>
  <div class="dates">
    <div class="date-box"><div class="date-label">تاريخ الإصدار</div><div class="date-value">{{ $invoice->issue_date->format('Y/m/d') }}</div></div>
    @if($invoice->due_date)<div class="date-box"><div class="date-label">تاريخ الاستحقاق</div><div class="date-value">{{ $invoice->due_date->format('Y/m/d') }}</div></div>@endif
    @if($invoice->project)<div class="date-box"><div class="date-label">المشروع</div><div class="date-value">{{ $invoice->project->name }}</div></div>@endif
  </div>
  <table>
    <thead><tr><th>البند</th><th class="text-left">الكمية</th><th class="text-left">السعر</th><th class="text-left">الإجمالي</th></tr></thead>
    <tbody>
    @foreach($invoice->items as $item)
      <tr><td>{{ $item->title }}@if($item->description)<br><small style="color:#6b7280">{{ $item->description }}</small>@endif</td><td class="text-left">{{ $item->quantity }}</td><td class="text-left">{{ number_format($item->unit_price,2) }} {{ $invoice->currency }}</td><td class="text-left">{{ number_format($item->total,2) }} {{ $invoice->currency }}</td></tr>
    @endforeach
    </tbody>
  </table>
  <div class="totals">
    <div class="totals-box">
      <div class="total-row"><span>المجموع الجزئي</span><span>{{ number_format($invoice->subtotal,2) }} {{ $invoice->currency }}</span></div>
      @if($invoice->tax_percent > 0)<div class="total-row"><span>ضريبة ({{ $invoice->tax_percent }}%)</span><span>{{ number_format($invoice->tax_amount,2) }} {{ $invoice->currency }}</span></div>@endif
      @if($invoice->discount_percent > 0)<div class="total-row"><span>خصم ({{ $invoice->discount_percent }}%)</span><span>-{{ number_format($invoice->discount_amount,2) }} {{ $invoice->currency }}</span></div>@endif
      <div class="total-row grand"><span>الإجمالي</span><span>{{ number_format($invoice->total,2) }} {{ $invoice->currency }}</span></div>
      @if($invoice->amount_paid > 0)<div class="total-row" style="color:#16a34a"><span>المدفوع</span><span>{{ number_format($invoice->amount_paid,2) }} {{ $invoice->currency }}</span></div><div class="total-row" style="font-weight:700"><span>المتبقي</span><span>{{ number_format($invoice->balance_due,2) }} {{ $invoice->currency }}</span></div>@endif
    </div>
  </div>
  @if($invoice->payments->count())
  <div class="payments">
    <h3>سجل المدفوعات</h3>
    <table><thead><tr><th>التاريخ</th><th>المبلغ</th><th>طريقة الدفع</th><th>المرجع</th></tr></thead>
    <tbody>@foreach($invoice->payments as $p)<tr><td>{{ $p->paid_at->format('Y/m/d') }}</td><td>{{ number_format($p->amount,2) }} {{ $invoice->currency }}</td><td>{{ $p->method }}</td><td>{{ $p->reference??'-' }}</td></tr>@endforeach</tbody></table>
  </div>
  @endif
  @if($invoice->notes)<div class="notes"><h3>ملاحظات</h3><p>{{ $invoice->notes }}</p></div>@endif
  @if($invoice->terms)<div class="notes" style="border-color:#10b981"><h3>الشروط والأحكام</h3><p>{{ $invoice->terms }}</p></div>@endif
  <div class="footer">شكراً لتعاملكم مع {{ $invoice->agency->name }} &bull; تم الإنشاء بواسطة AgencyFlow AI</div>
</div>
</body>
</html>
