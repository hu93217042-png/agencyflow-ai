<?php
namespace App\Http\Controllers\Agency;
use App\Http\Controllers\Controller;
use App\Models\{Client,Project,User};
use App\Services\ProjectService;
use Illuminate\Http\Request;
use Inertia\Inertia;
class ProjectController extends Controller {
    public function __construct(private ProjectService $ps) {}
    public function index(Request $request) {
        $agency = auth()->user()->agency;
        $projects = Project::where('agency_id',$agency->id)
            ->with(['client:id,company_name','creator:id,name'])->withCount('tasks')
            ->when($request->search,fn($q,$s)=>$q->where('name','like',"%$s%"))
            ->when($request->status,fn($q,$s)=>$q->where('status',$s))
            ->latest()->paginate(15)->withQueryString();
        return Inertia::render('Agency/Projects/Index',[
            'projects'=>$projects,
            'clients'=>Client::where('agency_id',$agency->id)->get(['id','company_name']),
            'statuses'=>Project::STATUSES,
        ]);
    }
    public function create() {
        $agency = auth()->user()->agency;
        return Inertia::render('Agency/Projects/Create',[
            'clients'=>Client::where('agency_id',$agency->id)->get(['id','company_name']),
            'users'=>User::where('agency_id',$agency->id)->where('status','active')->get(['id','name','avatar']),
            'statuses'=>Project::STATUSES,
        ]);
    }
    public function store(Request $request) {
        $request->validate(['name'=>'required|string|max:255','status'=>'required','priority'=>'required','budget'=>'nullable|numeric|min:0']);
        $project = $this->ps->create(auth()->user()->agency,$request->all());
        if ($request->member_ids) $project->members()->syncWithoutDetaching(collect($request->member_ids)->mapWithKeys(fn($id)=>[$id=>['role'=>'member']])->all());
        return redirect()->route('projects.show',$project)->with('success','تم إنشاء المشروع');
    }
    public function show(Project $project) {
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        $project->load(['client','creator','members','milestones','boards.columns.tasks.assignee']);
        return Inertia::render('Agency/Projects/Show',compact('project'));
    }
    public function edit(Project $project) {
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        $agency = auth()->user()->agency;
        return Inertia::render('Agency/Projects/Edit',[
            'project'=>$project->load('members'),
            'clients'=>Client::where('agency_id',$agency->id)->get(['id','company_name']),
            'users'=>User::where('agency_id',$agency->id)->get(['id','name','avatar']),
        ]);
    }
    public function update(Request $request,Project $project) {
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        $request->validate(['name'=>'required|string|max:255']);
        $project->update($request->all());
        return redirect()->route('projects.show',$project)->with('success','تم التحديث');
    }
    public function destroy(Project $project) {
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        $project->delete();
        return redirect()->route('projects.index')->with('success','تم الحذف');
    }
}
