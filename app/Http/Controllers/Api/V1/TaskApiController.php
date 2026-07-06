<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\{Task,Project};
use Illuminate\Http\Request;
class TaskApiController extends Controller {
    public function index(Request $request) {
        $agency=auth()->user()->agency;
        $tasks=Task::where('agency_id',$agency->id)
            ->with(['project:id,name','assignee:id,name,avatar'])
            ->when($request->project_id,fn($q,$p)=>$q->where('project_id',$p))
            ->when($request->status,fn($q,$s)=>$q->where('status',$s))
            ->when($request->assigned_to,fn($q,$a)=>$q->where('assigned_to',$a))
            ->whereNull('parent_task_id')->latest()->paginate($request->per_page??20);
        return response()->json($tasks);
    }
    public function store(Request $request) {
        $request->validate(['title'=>'required|string|max:255','project_id'=>'required|exists:projects,id','priority'=>'required|in:low,medium,high,critical']);
        $project=Project::findOrFail($request->project_id);
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        $task=Task::create(array_merge($request->all(),['agency_id'=>auth()->user()->agency_id,'created_by'=>auth()->id()]));
        return response()->json($task,201);
    }
    public function show(Task $task) {
        abort_unless($task->agency_id===auth()->user()->agency_id,403);
        return response()->json($task->load(['project','assignee','comments.user','attachments','checklistItems','subtasks']));
    }
    public function update(Request $request,Task $task) {
        abort_unless($task->agency_id===auth()->user()->agency_id,403);
        $task->update($request->all());
        if ($request->status==='done') { $task->update(['completed_at'=>now()]); $task->project->recalculateProgress(); }
        return response()->json($task->fresh());
    }
    public function destroy(Task $task) {
        abort_unless($task->agency_id===auth()->user()->agency_id,403);
        $task->delete();
        return response()->json(['message'=>'deleted'],204);
    }
}
