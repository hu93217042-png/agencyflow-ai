<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\{Invoice,Project,Task,TimeEntry,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ReportsApiController extends Controller {
    public function revenue(Request $request) {
        $agency=auth()->user()->agency;
        $data=Invoice::where('agency_id',$agency->id)->where('status','paid')
            ->when($request->year,fn($q,$y)=>$q->whereYear('paid_at',$y))
            ->select(DB::raw('MONTH(paid_at) month'),DB::raw('YEAR(paid_at) year'),DB::raw('SUM(total) total'),DB::raw('COUNT(*) count'))
            ->groupBy('year','month')->orderBy('year')->orderBy('month')->get();
        return response()->json($data);
    }
    public function projectPerformance(Request $request) {
        $agency=auth()->user()->agency;
        $projects=Project::where('agency_id',$agency->id)->withCount(['tasks','tasks as done_tasks_count'=>fn($q)=>$q->where('status','done')])->with(['client:id,company_name'])->get()->map(fn($p)=>['id'=>$p->id,'name'=>$p->name,'client'=>$p->client?->company_name,'status'=>$p->status,'progress'=>$p->progress,'budget'=>$p->budget,'spent'=>$p->spent,'tasks_count'=>$p->tasks_count,'completion_rate'=>$p->tasks_count>0?round(($p->done_tasks_count/$p->tasks_count)*100):0]);
        return response()->json($projects);
    }
    public function teamProductivity(Request $request) {
        $agency=auth()->user()->agency;
        $users=User::where('agency_id',$agency->id)->withCount(['assignedTasks','assignedTasks as done_tasks'=>fn($q)=>$q->where('status','done')])->get()->map(fn($u)=>['id'=>$u->id,'name'=>$u->name,'assigned_tasks'=>$u->assigned_tasks_count,'done_tasks'=>$u->done_tasks_count,'completion_rate'=>$u->assigned_tasks_count>0?round(($u->done_tasks_count/$u->assigned_tasks_count)*100):0,'total_hours'=>round(TimeEntry::where('user_id',$u->id)->where('agency_id',$agency->id)->sum('duration_seconds')/3600,2)]);
        return response()->json($users);
    }
    public function clientProfitability() {
        $agency=auth()->user()->agency;
        $data=DB::table('invoices')->where('invoices.agency_id',$agency->id)->where('invoices.status','paid')->join('clients','clients.id','=','invoices.client_id')->select('clients.id','clients.company_name',DB::raw('SUM(invoices.total) revenue'),DB::raw('COUNT(invoices.id) invoice_count'))->groupBy('clients.id','clients.company_name')->orderByDesc('revenue')->limit(10)->get();
        return response()->json($data);
    }
}
