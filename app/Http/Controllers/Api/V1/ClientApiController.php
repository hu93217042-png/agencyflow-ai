<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
class ClientApiController extends Controller {
    public function index(Request $request) {
        $agency=auth()->user()->agency;
        $clients=Client::where('agency_id',$agency->id)
            ->with(['category','assignedUser:id,name'])
            ->when($request->stage,fn($q,$s)=>$q->where('stage',$s))
            ->when($request->search,fn($q,$s)=>$q->where('company_name','like',"%$s%"))
            ->latest()->paginate($request->per_page??20);
        return response()->json($clients);
    }
    public function store(Request $request) {
        $request->validate(['company_name'=>'required|string|max:255','stage'=>'required|in:'.implode(',',Client::STAGES)]);
        $client=Client::create(array_merge($request->all(),['agency_id'=>auth()->user()->agency_id]));
        return response()->json($client,201);
    }
    public function show(Client $client) {
        abort_unless($client->agency_id===auth()->user()->agency_id,403);
        return response()->json($client->load(['contacts','activities','projects','invoices']));
    }
    public function update(Request $request,Client $client) {
        abort_unless($client->agency_id===auth()->user()->agency_id,403);
        $client->update($request->all());
        return response()->json($client->fresh());
    }
    public function destroy(Client $client) {
        abort_unless($client->agency_id===auth()->user()->agency_id,403);
        $client->delete();
        return response()->json(['message'=>'deleted'],204);
    }
}
