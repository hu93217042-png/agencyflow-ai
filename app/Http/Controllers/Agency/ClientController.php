<?php
namespace App\Http\Controllers\Agency;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
class ClientController extends Controller {
    public function index(Request $request) {
        $agency = auth()->user()->agency;
        $clients = Client::where('agency_id',$agency->id)
            ->with(['category','assignedUser:id,name'])
            ->when($request->search,fn($q,$s)=>$q->where('company_name','like',"%$s%")->orWhere('email','like',"%$s%"))
            ->when($request->stage,fn($q,$s)=>$q->where('stage',$s))
            ->latest()->paginate(20)->withQueryString();
        $categories = ClientCategory::where('agency_id',$agency->id)->get();
        return Inertia::render('Agency/Clients/Index',compact('clients','categories'));
    }
    public function create() {
        $agency = auth()->user()->agency;
        return Inertia::render('Agency/Clients/Create',[
            'categories'=>ClientCategory::where('agency_id',$agency->id)->get(),
            'users'=>User::where('agency_id',$agency->id)->where('status','active')->get(['id','name']),
            'stages'=>Client::STAGES,
        ]);
    }
    public function store(Request $request) {
        $request->validate(['company_name'=>'required|string|max:255','stage'=>'required|in:'.implode(',',Client::STAGES),'email'=>'nullable|email']);
        $client = Client::create(array_merge($request->all(),['agency_id'=>auth()->user()->agency_id]));
        return redirect()->route('clients.show',$client)->with('success','تم إنشاء العميل');
    }
    public function show(Client $client) {
        abort_unless($client->agency_id===auth()->user()->agency_id,403);
        $client->load(['category','assignedUser','contacts','projects','activities.user','invoices','files']);
        return Inertia::render('Agency/Clients/Show',compact('client'));
    }
    public function edit(Client $client) {
        abort_unless($client->agency_id===auth()->user()->agency_id,403);
        $agency = auth()->user()->agency;
        return Inertia::render('Agency/Clients/Edit',[
            'client'=>$client->load('contacts'),
            'categories'=>ClientCategory::where('agency_id',$agency->id)->get(),
            'users'=>User::where('agency_id',$agency->id)->get(['id','name']),
            'stages'=>Client::STAGES,
        ]);
    }
    public function update(Request $request,Client $client) {
        abort_unless($client->agency_id===auth()->user()->agency_id,403);
        $request->validate(['company_name'=>'required|string|max:255']);
        $client->update($request->all());
        return redirect()->route('clients.show',$client)->with('success','تم التحديث');
    }
    public function destroy(Client $client) {
        abort_unless($client->agency_id===auth()->user()->agency_id,403);
        $client->delete();
        return redirect()->route('clients.index')->with('success','تم الحذف');
    }
    public function updateStage(Request $request,Client $client) {
        abort_unless($client->agency_id===auth()->user()->agency_id,403);
        $request->validate(['stage'=>'required|in:'.implode(',',Client::STAGES)]);
        $old=$client->stage; $client->update(['stage'=>$request->stage]);
        $client->activities()->create(['user_id'=>auth()->id(),'type'=>'stage_change','title'=>"تغيير المرحلة: {$old} → {$request->stage}"]);
        return back()->with('success','تم التحديث');
    }
    public function addNote(Request $request,Client $client) {
        abort_unless($client->agency_id===auth()->user()->agency_id,403);
        $request->validate(['text'=>'required|string']);
        $client->activities()->create(['user_id'=>auth()->id(),'type'=>'note','title'=>'ملاحظة','description'=>$request->text]);
        return back()->with('success','تم إضافة الملاحظة');
    }
}
