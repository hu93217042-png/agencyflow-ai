<?php
namespace App\Http\Controllers\Agency;
use App\Http\Controllers\Controller;
use App\Models\{Client,Meeting,MeetingAttendee,Project,User};
use App\Services\AiService;
use Illuminate\Http\Request;
use Inertia\Inertia;
class MeetingController extends Controller {
    public function __construct(private AiService $ai) {}
    public function index(Request $request) {
        $agency=auth()->user()->agency;
        $meetings=Meeting::where('agency_id',$agency->id)
            ->with(['project:id,name','client:id,company_name','organizer:id,name','attendees'])
            ->when($request->status,fn($q,$s)=>$q->where('status',$s))
            ->orderBy('starts_at')->paginate(20)->withQueryString();
        return Inertia::render('Agency/Meetings/Index',compact('meetings'));
    }
    public function create() {
        $agency=auth()->user()->agency;
        return Inertia::render('Agency/Meetings/Create',[
            'projects'=>Project::where('agency_id',$agency->id)->get(['id','name']),
            'clients'=>Client::where('agency_id',$agency->id)->get(['id','company_name']),
            'users'=>User::where('agency_id',$agency->id)->get(['id','name','avatar']),
        ]);
    }
    public function store(Request $request) {
        $request->validate(['title'=>'required|string|max:255','starts_at'=>'required|date','ends_at'=>'nullable|date|after:starts_at','provider'=>'required|in:none,google_meet,zoom,teams,other']);
        $meeting=Meeting::create(array_merge($request->except('attendees'),['agency_id'=>auth()->user()->agency_id,'organizer_id'=>auth()->id()]));
        if ($request->attendee_ids) {
            foreach ($request->attendee_ids as $userId) {
                MeetingAttendee::create(['meeting_id'=>$meeting->id,'user_id'=>$userId,'response_status'=>'pending']);
            }
        }
        return redirect()->route('meetings.show',$meeting)->with('success','تم إنشاء الاجتماع');
    }
    public function show(Meeting $meeting) {
        abort_unless($meeting->agency_id===auth()->user()->agency_id,403);
        $meeting->load(['project','client','organizer','attendees.user','attendees.client']);
        return Inertia::render('Agency/Meetings/Show',compact('meeting'));
    }
    public function edit(Meeting $meeting) {
        abort_unless($meeting->agency_id===auth()->user()->agency_id,403);
        $agency=auth()->user()->agency;
        return Inertia::render('Agency/Meetings/Edit',[
            'meeting'=>$meeting->load('attendees'),
            'projects'=>\App\Models\Project::where('agency_id',$agency->id)->get(['id','name']),
            'users'=>\App\Models\User::where('agency_id',$agency->id)->get(['id','name','avatar']),
        ]);
    }
        public function update(Request $request,Meeting $meeting) {
        abort_unless($meeting->agency_id===auth()->user()->agency_id,403);
        $meeting->update($request->all());
        return back()->with('success','تم التحديث');
    }
    public function destroy(Meeting $meeting) {
        abort_unless($meeting->agency_id===auth()->user()->agency_id,403);
        $meeting->delete();
        return redirect()->route('meetings.index')->with('success','تم الحذف');
    }
    public function summarize(Request $request,Meeting $meeting) {
        abort_unless($meeting->agency_id===auth()->user()->agency_id,403);
        $request->validate(['notes'=>'required|string|min:20']);
        $summary=$this->ai->summarizeMeeting(auth()->user()->agency,$request->notes,$meeting->title);
        $meeting->update(['notes'=>$request->notes,'ai_summary'=>$summary,'status'=>'completed']);
        return back()->with('success','تم إنشاء الملخص');
    }
}
