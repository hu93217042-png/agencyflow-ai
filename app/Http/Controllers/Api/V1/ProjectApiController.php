<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\Request;
class ProjectApiController extends Controller {
    public function __construct(private ProjectService $ps) {}
    public function index(Request $request) {
        $agency=auth()->user()->agency;
        $projects=Project::where('agency_id',$agency->id)
            ->with(['client:id,company_name','creator:id,name'])->withCount('tasks')
            ->when($request->status,fn($q,$s)=>$q->where('status',$s))
            ->latest()->paginate($request->per_page??15);
        return response()->json($projects);
    }
    public function store(Request $request) {
        $request->validate(['name'=>'required|string|max:255','status'=>'required','priority'=>'required']);
        $project=$this->ps->create(auth()->user()->agency,$request->all());
        return response()->json($project->load('members'),201);
    }
    public function show(Project $project) {
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        return response()->json($project->load(['client','creator','members','tasks','milestones']));
    }
    public function update(Request $request,Project $project) {
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        $project->update($request->all());
        return response()->json($project->fresh());
    }
    public function destroy(Project $project) {
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        $project->delete();
        return response()->json(['message'=>'deleted'],204);
    }
}
