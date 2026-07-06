<?php
namespace App\Http\Controllers\Agency;
use App\Http\Controllers\Controller;
use App\Models\{Project,Task,TimeEntry};
use Illuminate\Http\Request;
use Inertia\Inertia;
class TimeEntryController extends Controller {
    public function index(Request $request) {
        $agency=auth()->user()->agency;
        $entries=TimeEntry::where('agency_id',$agency->id)
            ->with(['user:id,name,avatar','project:id,name','task:id,title'])
            ->when($request->project_id,fn($q,$p)=>$q->where('project_id',$p))
            ->when($request->user_id,fn($q,$u)=>$q->where('user_id',$u))
            ->when($request->date_from,fn($q,$d)=>$q->whereDate('started_at','>=',$d))
            ->when($request->date_to,fn($q,$d)=>$q->whereDate('started_at','<=',$d))
            ->latest('started_at')->paginate(30)->withQueryString();
        $totalHours=TimeEntry::where('agency_id',$agency->id)->sum('duration_seconds')/3600;
        $activeEntry=TimeEntry::where('user_id',auth()->id())->whereNull('ended_at')->whereNotNull('started_at')->latest()->first();
        $totalHoursMonth=TimeEntry::where('agency_id',$agency->id)->whereMonth('started_at',now()->month)->sum('duration_seconds')/3600;
        return Inertia::render('Agency/Time/Index',[
            'entries'=>$entries,
            'projects'=>Project::where('agency_id',$agency->id)->get(['id','name']),
            'tasks'=>Task::where('agency_id',$agency->id)->get(['id','title','project_id']),
            'stats'=>['total_hours_month'=>round($totalHoursMonth,1)],
            'active_entry'=>$activeEntry?->load('project','task'),
        ]);
    }
    public function store(Request $request) {
        $request->validate(['project_id'=>'required|exists:projects,id','duration_minutes'=>'required|integer|min:1','description'=>'nullable|string','started_at'=>'required|date']);
        $project=Project::findOrFail($request->project_id);
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        $rate=auth()->user()->hourly_rate??0;
        $durationSeconds=$request->duration_minutes * 60;
        $cost=($durationSeconds/3600)*$rate;
        $data = $request->except('duration_minutes');
        $data['duration_seconds'] = $durationSeconds;
        TimeEntry::create(array_merge($data,['agency_id'=>auth()->user()->agency_id,'user_id'=>auth()->id(),'hourly_rate'=>$rate,'cost'=>$cost,'source'=>'manual']));
        return back()->with('success','تم تسجيل الوقت');
    }
    public function startTimer(Request $request) {
        $request->validate(['project_id'=>'required|exists:projects,id']);
        // Stop any running timer first
        TimeEntry::where('user_id',auth()->id())->whereNull('ended_at')->whereNotNull('started_at')->update(['ended_at'=>now()]);
        $entry=TimeEntry::create(['agency_id'=>auth()->user()->agency_id,'user_id'=>auth()->id(),'project_id'=>$request->project_id,'task_id'=>$request->task_id,'description'=>$request->description,'started_at'=>now(),'source'=>'timer']);
        return response()->json(['entry'=>$entry,'started_at'=>now()->toISOString()]);
    }
    public function stopTimer(Request $request) {
        $entry=TimeEntry::where('user_id',auth()->id())->whereNull('ended_at')->whereNotNull('started_at')->latest()->first();
        if (!$entry) return response()->json(['error'=>'لا يوجد مؤقت نشط'],404);
        $duration=now()->diffInSeconds($entry->started_at);
        $rate=auth()->user()->hourly_rate??0;
        $entry->update(['ended_at'=>now(),'duration_seconds'=>$duration,'hourly_rate'=>$rate,'cost'=>($duration/3600)*$rate]);
        return response()->json(['entry'=>$entry,'duration'=>$duration]);
    }
    public function destroy(TimeEntry $entry) {
        abort_unless($entry->agency_id===auth()->user()->agency_id,403);
        $entry->delete();
        return back()->with('success','تم الحذف');
    }
}
