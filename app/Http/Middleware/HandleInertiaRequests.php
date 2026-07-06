<?php
namespace App\Http\Middleware;

use App\Models\AiUsageQuota;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user   = $request->user();
        $agency = $user?->agency;

        $unreadNotifications = $user?->unreadNotifications()->latest()->take(10)->get();

        $aiQuota = null;
        if ($agency) {
            $period  = now()->format('Y-m');
            $quota   = AiUsageQuota::where('agency_id', $agency->id)->where('period', $period)->first();
            $plan    = $agency->subscription?->plan;
            $aiQuota = [
                'used'  => $quota?->credits_used  ?? 0,
                'limit' => $plan?->ai_monthly_credits ?? 0,
                'level' => $plan?->ai_level ?? 'limited',
            ];
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user'        => $user?->only('id', 'name', 'email', 'avatar', 'agency_id', 'job_title'),
                'roles'       => $user?->getRoleNames() ?? [],
                'permissions' => $user?->getAllPermissions()->pluck('name') ?? [],
            ],
            'agency'       => $agency?->only('id', 'name', 'slug', 'logo', 'currency', 'timezone', 'status'),
            'subscription' => [
                'plan'   => $agency?->subscription?->plan?->only('name', 'slug', 'ai_level', 'max_users', 'max_projects'),
                'status' => $agency?->subscription?->status,
            ],
            'notifications' => $unreadNotifications ?? [],
            'unread_count'  => $unreadNotifications?->count() ?? 0,
            'ai_quota'      => $aiQuota,
            'flash' => [
                'success' => $request->session()->get('success'),
                'error'   => $request->session()->get('error'),
                'info'    => $request->session()->get('info'),
            ],
        ];
    }
}
