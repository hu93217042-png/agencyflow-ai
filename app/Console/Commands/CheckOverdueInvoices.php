<?php
namespace App\Console\Commands;
use App\Models\Invoice;
use Illuminate\Console\Command;
class CheckOverdueInvoices extends Command {
    protected $signature = 'invoices:check-overdue';
    protected $description = 'Mark overdue invoices and send notifications';
    public function handle(): void {
        $count = Invoice::where('status','sent')
            ->where('due_date','<',now())
            ->update(['status'=>'overdue']);
        $this->info("Marked {$count} invoices as overdue.");
    }
}
