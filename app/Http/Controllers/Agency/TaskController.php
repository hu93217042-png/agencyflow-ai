<?php
namespace App\Http\Controllers\Agency;
use App\Http\Controllers\Controller;
use App\Models\{Task,Project,TaskColumn,User};
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
class TaskController extends Controller {
    public function __construct(private NotificationService $ns) {}
    public function index(Request $request) {
        $agency = auth()->user()->agency;
        $tasks = Task::where('agency_id',$agency->id)
            ->with(['project:id,name','assignee:id,name,avatar','creator:id,name'])
            ->when($request->project_id,fn($q,$p)=>$q->where('project_id',$p))
            ->when($request->status,fn($q,$s)=>$q->where('status',$s))
            ->when($request->priority,fn($q,$p)=>$q->where('priority',$p))
            ->when($request->assigned_to,fn($q,$a)=>$q->where('assigned_to',$a))
            ->whereNull('parent_task_id')
            ->latest()->paginate(20)->withQueryString();
        return Inertia::render('Agency/Tasks/Index',[
            'tasks'=>$tasks,
            'projects'=>Project::where('agency_id',$agency->id)->get(['id','name']),
            'users'=>User::where('agency_id',$agency->id)->get(['id','name','avatar']),
        ]);
    }
    public function store(Request $request) {
        $request->validate(['title'=>'required|string|max:255','project_id'=>'required|exists:projects,id','priority'=>'required']);
        $project = Project::findOrFail($request->project_id);
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        $column = $request->task_column_id ?? $project->boards()->first()?->columns()->orderBy('sort_order')->first()?->id;
        $task = Task::create(array_merge($request->all(),[
            'agency_id'=>auth()->user()->agency_id,
            'created_by'=>auth()->id(),
            'task_column_id'=>$column,
            'sort_order'=>Task::where('task_column_id',$column)->max('sort_order')+1,
        ]));
        if ($task->assigned_to && $task->assigned_to!==auth()->id()) {
            $this->ns->notifyTaskAssigned(User::find($task->assigned_to),$task);
        }
        $project->recalculateProgress();
        return back()->with('success','تم إنشاء المهمة');
    }
    public function show(Task $task) {
        abort_unless($task->agency_id===auth()->user()->agency_id,403);
        $task->load(['project','assignee','creator','comments.user','attachments','checklistItems','subtasks.assignee','timeEntries.user']);
        $users=User::where('agency_id',$task->agency_id)->get(['id','name','avatar']);
        return Inertia::render('Agency/Tasks/Show',compact('task','users'));
    }
    public function update(Request $request,Task $task) {
        abort_unless($task->agency_id===auth()->user()->agency_id,403);
        $task->update($request->all());
        if ($request->status==='done' && !$task->completed_at) $task->update(['completed_at'=>now()]);
        $task->project->recalculateProgress();
        return back()->with('success','تم التحديث');
    }
    public function destroy(Task $task) {
        abort_unless($task->agency_id===auth()->user()->agency_id,403);
        $project=$task->project; $task->delete(); $project->recalculateProgress();
        return back()->with('success','تم الحذف');
    }
    public function moveColumn(Request $request,Task $task) {
        abort_unless($task->agency_id===auth()->user()->agency_id,403);
        $request->validate(['column_id'=>'required|exists:task_columns,id','sort_order'=>'required|integer']);
        $col = TaskColumn::findOrFail($request->column_id);
        $task->update(['task_column_id'=>$col->id,'sort_order'=>$request->sort_order,'status'=>$col->is_done_column?'done':'in_progress']);
        if ($col->is_done_column) $task->update(['completed_at'=>now()]);
        $task->project->recalculateProgress();
        return response()->json(['success'=>true]);
    }
    public function addComment(Request $request,Task $task) {
        abort_unless($task->agency_id===auth()->user()->agency_id,403);
        $request->validate(['body'=>'required|string']);
        $task->comments()->create(['user_id'=>auth()->id(),'comment'=>$request->body,'is_client_visible'=>$request->boolean('is_client_visible',true)]);
        return back()->with('success','تم إضافة التعليق');
    }
    public function uploadAttachment(Request $request,Task $task) {
        abort_unless($task->agency_id===auth()->user()->agency_id,403);
        $request->validate(['file'=>'required|file|max:51200']);
        $file=$request->file('file');
        $path=$file->store("tasks/{$task->id}",'public');
        $task->attachments()->create(['uploaded_by'=>auth()->id(),'original_name'=>$file->getClientOriginalName(),'path'=>$path,'disk'=>'public','mime_type'=>$file->getMimeType(),'size'=>$file->getSize()]);
        return back()->with('success','تم رفع الملف');
    }
}
