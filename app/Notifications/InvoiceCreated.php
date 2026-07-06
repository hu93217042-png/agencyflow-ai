<?php
namespace App\Notifications;
use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class InvoiceCreated extends Notification implements ShouldQueue {
    use Queueable;
    public function __construct(public Invoice $invoice) {}
    public function via(object $notifiable): array { return ['mail', 'database']; }
    public function toMail(object $notifiable): MailMessage {
        return (new MailMessage)
            ->subject('فاتورة جديدة: '.$this->invoice->invoice_number)
            ->greeting('مرحباً '.$notifiable->name)
            ->line('تم إصدار فاتورة جديدة بقيمة '.$this->invoice->total.' '.$this->invoice->currency)
            ->line('تاريخ الاستحقاق: '.$this->invoice->due_date?->format('Y-m-d'))
            ->action('عرض الفاتورة', url('/client/invoices/'.$this->invoice->id))
            ->line('شكراً لتعاملك معنا');
    }
    public function toArray(object $notifiable): array {
        return [
            'title'          => 'فاتورة جديدة: '.$this->invoice->invoice_number,
            'type'           => 'invoice_created',
            'invoice_id'     => $this->invoice->id,
            'amount'         => $this->invoice->total,
        ];
    }
}
