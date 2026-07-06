<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
class InvoiceApiController extends Controller {
    public function __construct(private InvoiceService $is) {}
    public function index(Request $request) {
        $agency=auth()->user()->agency;
        $invoices=Invoice::where('agency_id',$agency->id)
            ->with(['client:id,company_name'])
            ->when($request->status,fn($q,$s)=>$q->where('status',$s))
            ->latest()->paginate($request->per_page??20);
        return response()->json($invoices);
    }
    public function show(Invoice $invoice) {
        abort_unless($invoice->agency_id===auth()->user()->agency_id,403);
        return response()->json($invoice->load(['client','items','payments']));
    }
    public function generatePdf(Invoice $invoice) {
        abort_unless($invoice->agency_id===auth()->user()->agency_id,403);
        $path=$this->is->generatePdf($invoice);
        return response()->json(['pdf_url'=>Storage::url($path)]);
    }
}
