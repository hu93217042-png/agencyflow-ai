<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\{Client,Invoice,Project,Task};
use Inertia\Inertia;
class DashboardController extends Controller {
    public function index() {
        $user=auth()->user();
        $client=Client::where('user_id',$user->id)->firstOrFail();
        $projects=Project::where('client_id',$client->id)->where('is_client_visible',true)->with('tasks')->get();
        $invoices=Invoice::where('client_id',$client->id)->latest()->take(5)->get();
        $pendingApprovals=Task::whereIn('project_id',$projects->pluck('id'))->where('is_client_visible',true)->where('status','review')->get();
        return Inertia::render('Client/Dashboard',compact('client','projects','invoices','pendingApprovals'));
    }
    public function projects() {
        $client=Client::where('user_id',auth()->id())->firstOrFail();
        $projects=Project::where('client_id',$client->id)->where('is_client_visible',true)->with(['tasks','members:id,name,avatar','milestones'])->paginate(10);
        return Inertia::render('Client/Projects',compact('client','projects'));
    }
    public function invoices() {
        $client=Client::where('user_id',auth()->id())->firstOrFail();
        $invoices=Invoice::where('client_id',$client->id)->with('items')->latest()->paginate(15);
        return Inertia::render('Client/Invoices',compact('client','invoices'));
    }
    public function files() {
        $client=Client::where('user_id',auth()->id())->firstOrFail();
        $projectIds=Project::where('client_id',$client->id)->pluck('id');
        $files=\App\Models\File::whereIn('project_id',$projectIds)->where('is_client_visible',true)->orWhere('client_id',$client->id)->latest()->paginate(20);
        return Inertia::render('Client/Files',compact('files'));
    }
    public function approveTask(\Illuminate\Http\Request $request,Task $task) {
        $client=Client::where('user_id',auth()->id())->firstOrFail();
        abort_unless(Project::where('id',$task->project_id)->where('client_id',$client->id)->exists(),403);
        $task->update(['status'=>$request->approved?'done':'in_progress']);
        return back()->with('success',$request->approved?'تمت الموافقة':'تم الرفض');
    }
}
