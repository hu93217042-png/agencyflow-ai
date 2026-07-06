<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\User;
use App\Models\SubscriptionPlan;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;
class RegisteredUserController extends Controller {
    public function create(): Response {
        $plans = SubscriptionPlan::where('is_active',true)->orderBy('sort_order')->get();
        return Inertia::render('Auth/Register', compact('plans'));
    }
    public function store(Request $request): RedirectResponse {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|string|email|max:255|unique:users',
            'password'      => ['required','confirmed',Rules\Password::defaults()],
            'agency_name'   => 'required|string|max:255',
        ]);
        $agency = Agency::create([
            'name'          => $request->agency_name,
            'slug'          => Str::slug($request->agency_name).'-'.Str::random(4),
            'email'         => $request->email,
            'status'        => 'trial',
            'trial_ends_at' => now()->addDays(14),
        ]);
        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'agency_id' => $agency->id,
            'status'    => 'active',
        ]);
        $agency->update(['owner_id' => $user->id]);
        $user->assignRole('agency-owner');
        // Create basic trial subscription
        $basicPlan = SubscriptionPlan::where('slug','basic')->first();
        if ($basicPlan) {
            $agency->subscriptions()->create([
                'subscription_plan_id' => $basicPlan->id,
                'billing_cycle'        => 'monthly',
                'status'               => 'trialing',
                'amount'               => 0,
                'trial_ends_at'        => now()->addDays(14),
            ]);
        }
        event(new Registered($user));
        Auth::login($user);
        return redirect()->route('dashboard');
    }
}
