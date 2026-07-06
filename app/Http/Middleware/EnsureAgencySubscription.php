<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class EnsureAgencySubscription {
    public function handle(Request $request, Closure $next) {
        $user=auth()->user();
        if (!$user || $user->hasRole('super-admin') || $user->hasRole('client')) return $next($request);
        $agency=$user->agency;
        if (!$agency) return redirect()->route('login')->with('error','لا يوجد حساب وكالة مرتبط');
        if ($agency->status==='suspended') return redirect()->route('billing.suspended');
        if ($agency->status==='trial' && $agency->trial_ends_at && $agency->trial_ends_at->isPast()) return redirect()->route('billing.trial-expired');
        if ($agency->status==='cancelled') return redirect()->route('billing.cancelled');
        return $next($request);
    }
}
