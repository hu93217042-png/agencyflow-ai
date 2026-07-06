<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Agency,Invoice,Subscription,SubscriptionPlan,User};
use Inertia\Inertia;
class DashboardController extends Controller {
    public function index() {
        return Inertia::render('Admin/Dashboard',[
            'stats'=>[
                'total_agencies'=>Agency::count(),
                'active_agencies'=>Agency::where('status','active')->count(),
                'trial_agencies'=>Agency::where('status','trial')->count(),
                'total_users'=>User::count(),
                'total_revenue'=>Invoice::where('status','paid')->sum('total'),
                'mrr'=>Subscription::where('status','active')->where('billing_cycle','monthly')->sum('amount'),
                'active_subscriptions'=>Subscription::where('status','active')->count(),
            ],
            'recent_agencies'=>Agency::with('subscription.plan','owner')->latest()->take(10)->get(),
        ]);
    }
    public function agencies() {
        $agencies=Agency::with(['owner:id,name,email','subscription.plan'])->withCount('users','projects','clients')->latest()->paginate(20);
        return Inertia::render('Admin/Agencies',compact('agencies'));
    }
    public function plans() {
        $plans=SubscriptionPlan::orderBy('sort_order')->get();
        return Inertia::render('Admin/Plans',compact('plans'));
    }
    public function updatePlan(\Illuminate\Http\Request $request,SubscriptionPlan $plan) {
        $request->validate(['price_monthly'=>'required|numeric|min:0','price_yearly'=>'required|numeric|min:0','max_users'=>'nullable|integer|min:1','max_projects'=>'nullable|integer|min:1','ai_level'=>'required|in:none,limited,full','is_active'=>'required|boolean']);
        $plan->update($request->all());
        return back()->with('success','تم التحديث');
    }
    public function suspendAgency(\Illuminate\Http\Request $request,Agency $agency) {
        $agency->update(['status'=>$request->status??'suspended']);
        return back()->with('success','تم تحديث حالة الوكالة');
    }

    public function storePlan(\Illuminate\Http\Request $request) {
        $request->validate([
            'name'           => 'required|string|max:255',
            'slug'           => 'required|string|max:100|unique:subscription_plans,slug',
            'price_monthly'  => 'required|numeric|min:0',
            'price_yearly'   => 'required|numeric|min:0',
            'max_users'      => 'nullable|integer|min:1',
            'max_projects'   => 'nullable|integer|min:1',
            'ai_level'       => 'required|in:none,limited,full',
            'ai_monthly_credits' => 'nullable|integer|min:0',
            'is_active'      => 'boolean',
        ]);
        SubscriptionPlan::create(array_merge($request->all(), [
            'sort_order' => SubscriptionPlan::max('sort_order') + 1,
        ]));
        return back()->with('success', 'تم إنشاء الخطة');
    }
}
