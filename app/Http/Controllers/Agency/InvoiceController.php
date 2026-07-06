<?php
namespace App\Http\Controllers\Agency;
use App\Http\Controllers\Controller;
use App\Models\{Client,Invoice,InvoiceItem,Quote,Project};
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
class InvoiceController extends Controller {
    public function __construct(private InvoiceService $is) {}
    public function index(Request $request) {
        $agency = auth()->user()->agency;
        $invoices = Invoice::where('agency_id',$agency->id)
            ->with(['client:id,company_name','creator:id,name'])
            ->when($request->status,fn($q,$s)=>$q->where('status',$s))
            ->when($request->client_id,fn($q,$c)=>$q->where('client_id',$c))
            ->latest()->paginate(20)->withQueryString();
        $summary = [
            'total'=>Invoice::where('agency_id',$agency->id)->sum('total'),
            'paid'=>Invoice::where('agency_id',$agency->id)->where('status','paid')->sum('total'),
            'pending'=>Invoice::where('agency_id',$agency->id)->whereIn('status',['sent','partially_paid'])->sum('total'),
            'overdue'=>Invoice::where('agency_id',$agency->id)->where('status','overdue')->sum('total'),
        ];
        return Inertia::render('Agency/Invoices/Index',[
            'invoices'=>$invoices,'summary'=>$summary,
            'clients'=>Client::where('agency_id',$agency->id)->get(['id','company_name']),
        ]);
    }
    public function create() {
        $agency = auth()->user()->agency;
        return Inertia::render('Agency/Invoices/Create',[
            'clients'=>Client::where('agency_id',$agency->id)->get(['id','company_name']),
            'projects'=>Project::where('agency_id',$agency->id)->get(['id','name']),
            'invoice_number'=>$this->is->generateNumber($agency->id),
        ]);
    }
    public function store(Request $request) {
        $request->validate(['client_id'=>'required|exists:clients,id','issue_date'=>'required|date','items'=>'required|array|min:1','items.*.title'=>'required|string','items.*.quantity'=>'required|numeric|min:0','items.*.unit_price'=>'required|numeric|min:0']);
        $agency = auth()->user()->agency;
        $invoice = Invoice::create(array_merge($request->except('items'),['agency_id'=>$agency->id,'created_by'=>auth()->id(),'invoice_number'=>$this->is->generateNumber($agency->id)]));
        foreach ($request->items as $i=>$item) {
            $item['total']=$item['quantity']*$item['unit_price'];
            $item['sort_order']=$i;
            $invoice->items()->create($item);
        }
        $this->is->recalculate($invoice->load('items'));
        return redirect()->route('invoices.show',$invoice)->with('success','تم إنشاء الفاتورة');
    }
    public function show(Invoice $invoice) {
        abort_unless($invoice->agency_id===auth()->user()->agency_id,403);
        $invoice->load(['client','project','items','payments.recorder','creator','agency']);
        return Inertia::render('Agency/Invoices/Show',compact('invoice'));
    }
    public function edit(Invoice $invoice) {
        abort_unless($invoice->agency_id===auth()->user()->agency_id,403);
        abort_if($invoice->status==='paid',403,'لا يمكن تعديل فاتورة مدفوعة');
        $agency=auth()->user()->agency;
        return Inertia::render('Agency/Invoices/Edit',[
            'invoice'=>$invoice->load('items'),
            'clients'=>Client::where('agency_id',$agency->id)->get(['id','company_name']),
            'projects'=>Project::where('agency_id',$agency->id)->get(['id','name']),
        ]);
    }
    public function update(Request $request,Invoice $invoice) {
        abort_unless($invoice->agency_id===auth()->user()->agency_id,403);
        $invoice->update($request->except('items'));
        if ($request->items) {
            $invoice->items()->delete();
            foreach ($request->items as $i=>$item) {
                $item['total']=$item['quantity']*$item['unit_price']; $item['sort_order']=$i;
                $invoice->items()->create($item);
            }
            $this->is->recalculate($invoice->load('items'));
        }
        return redirect()->route('invoices.show',$invoice)->with('success','تم التحديث');
    }
    public function destroy(Invoice $invoice) {
        abort_unless($invoice->agency_id===auth()->user()->agency_id,403);
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success','تم الحذف');
    }
    public function send(Invoice $invoice) {
        abort_unless($invoice->agency_id===auth()->user()->agency_id,403);
        $invoice->update(['status'=>'sent','sent_at'=>now()]);
        if ($invoice->client->user) $invoice->client->user->notify(new \App\Notifications\InvoiceCreated($invoice));
        return back()->with('success','تم إرسال الفاتورة');
    }
    public function recordPayment(Request $request,Invoice $invoice) {
        abort_unless($invoice->agency_id===auth()->user()->agency_id,403);
        $request->validate(['amount'=>'required|numeric|min:0.01','method'=>'required|string','paid_at'=>'required|date']);
        $this->is->recordPayment($invoice,$request->all());
        return back()->with('success','تم تسجيل الدفعة');
    }
    public function downloadPdf(Invoice $invoice) {
        abort_unless($invoice->agency_id===auth()->user()->agency_id,403);
        $path=$this->is->generatePdf($invoice);
        return Storage::download($path,"invoice-{$invoice->invoice_number}.pdf");
    }
}
