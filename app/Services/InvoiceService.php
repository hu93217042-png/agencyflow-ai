<?php
namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    public function recalculate(Invoice $invoice): void
    {
        $subtotal = $invoice->items->sum(fn($i) => $i->quantity * $i->unit_price);
        $taxAmount = $subtotal * ($invoice->tax_percent / 100);
        $discountAmount = $subtotal * ($invoice->discount_percent / 100);
        $total = $subtotal + $taxAmount - $discountAmount;

        $invoice->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total' => $total,
        ]);
    }

    public function recordPayment(Invoice $invoice, array $data): Payment
    {
        $payment = Payment::create([
            'invoice_id'  => $invoice->id,
            'amount'      => $data['amount'],
            'currency'    => $invoice->currency,
            'method'      => $data['method'],
            'reference'   => $data['reference'] ?? null,
            'paid_at'     => $data['paid_at'],
            'notes'       => $data['notes'] ?? null,
            'recorded_by' => auth()->id(),
        ]);

        $totalPaid = $invoice->payments()->sum('amount');
        $invoice->update(['amount_paid' => $totalPaid]);

        if ($totalPaid >= $invoice->total) {
            $invoice->update(['status' => 'paid', 'paid_at' => now()]);
        } elseif ($totalPaid > 0) {
            $invoice->update(['status' => 'partially_paid']);
        }

        return $payment;
    }

    public function generatePdf(Invoice $invoice): string
    {
        $invoice->load(['agency', 'client', 'items', 'payments']);

        $pdf  = Pdf::loadView('pdfs.invoice', compact('invoice'));
        $path = "invoices/{$invoice->agency_id}/{$invoice->invoice_number}.pdf";

        Storage::put($path, $pdf->output());
        $invoice->update(['pdf_path' => $path]);

        return $path;
    }

    public function generateNumber(int $agencyId): string
    {
        $count = Invoice::where('agency_id', $agencyId)->count() + 1;
        return 'INV-'.str_pad($count, 5, '0', STR_PAD_LEFT);
    }

    public function generateQuoteNumber(int $agencyId): string
    {
        $count = \App\Models\Quote::where('agency_id', $agencyId)->count() + 1;
        return 'QUO-'.str_pad($count, 5, '0', STR_PAD_LEFT);
    }
}
