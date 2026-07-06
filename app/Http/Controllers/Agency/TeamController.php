<?php
namespace App\Http\Controllers\Agency;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
class TeamController extends Controller {
    public function index() {
        $agency=auth()->user()->agency;
        $members=User::where('agency_id',$agency->id)->with('roles')->withCount(['assignedTasks','timeEntries'])->get();
        return Inertia::render('Agency/Team/Index',compact('members'));
    }
    public function create() {
        return Inertia::render('Agency/Team/Create',['roles'=>['employee','agency-owner']]);
    }
    public function store(Request $request) {
        $request->validate(['name'=>'required|string|max:255','email'=>'required|email|unique:users,email','password'=>'required|string|min:8','role'=>'required|in:employee,agency-owner','job_title'=>'nullable|string','hourly_rate'=>'nullable|numeric|min:0']);
        $agency=auth()->user()->agency;
        $user=User::create(['name'=>$request->name,'email'=>$request->email,'password'=>Hash::make(\Str::random(16)),'agency_id'=>$agency->id,'job_title'=>$request->job_title,'hourly_rate'=>$request->hourly_rate,'status'=>'active']);
        $user->assignRole($request->role);
        // Send invitation email
        \Illuminate\Support\Facades\Password::sendResetLink(['email'=>$user->email]);
        return redirect()->route('team.index')->with('success','تم إرسال الدعوة');
    }
    public function update(Request $request,User $user) {
        abort_unless($user->agency_id===auth()->user()->agency_id,403);
        $request->validate(['name'=>'required|string|max:255','job_title'=>'nullable|string','hourly_rate'=>'nullable|numeric|min:0','status'=>'required|in:active,inactive']);
        $user->update($request->only('name','job_title','hourly_rate','status'));
        return back()->with('success','تم التحديث');
    }
    public function destroy(User $user) {
        abort_unless($user->agency_id===auth()->user()->agency_id,403);
        abort_if($user->id===auth()->id(),403,'لا يمكنك حذف نفسك');
        $user->delete();
        return back()->with('success','تم الحذف');
    }
}
