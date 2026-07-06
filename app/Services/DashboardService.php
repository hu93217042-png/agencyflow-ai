<?php
namespace App\Services;

use App\Models\Agency;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Task;
use App\Models\TimeEntry;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getAgencyStats(Agency $agency): array
    {
        $agencyId = $agency->id;

        $revenue = Invoice::where('agency_id', $agencyId)
            ->where('status', 'paid')
            ->whereYear('paid_at', now()->year)
            ->sum('total');

        $pending = Invoice::where('agency_id', $agencyId)
            ->whereIn('status', ['sent', 'partially_paid'])
            ->sum('total');

        $overdue = Invoice::where('agency_id', $agencyId)
            ->where('status', 'overdue')
            ->count();

        $monthlyRevenue = Invoice::where('agency_id', $agencyId)
            ->where('status', 'paid')
            ->whereYear('paid_at', now()->year)
            ->select(DB::raw('MONTH(paid_at) as month'), DB::raw('SUM(total) as total'))
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $revenueChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $revenueChart[] = ['month' => $m, 'total' => $monthlyRevenue[$m] ?? 0];
        }

        return [
            'total_clients'        => Client::where('agency_id', $agencyId)->count(),
            'active_clients'       => Client::where('agency_id', $agencyId)->where('stage', 'active')->count(),
            'active_projects'      => Project::where('agency_id', $agencyId)->where('status', 'active')->count(),
            'completed_projects'   => Project::where('agency_id', $agencyId)->where('status', 'completed')->count(),
            'total_tasks'          => Task::where('agency_id', $agencyId)->count(),
            'pending_tasks'        => Task::where('agency_id', $agencyId)->whereIn('status', ['todo', 'in_progress'])->count(),
            'overdue_tasks'        => Task::where('agency_id', $agencyId)->where('due_date', '<', now())->whereNotIn('status', ['done', 'cancelled'])->count(),
            'revenue_ytd'          => $revenue,
            'pending_invoices'     => $pending,
            'overdue_invoices'     => $overdue,
            'total_hours_month'    => (int) (TimeEntry::where('agency_id', $agencyId)->whereMonth('started_at', now()->month)->sum('duration_seconds') / 3600),
            'team_members'         => \App\Models\User::where('agency_id', $agencyId)->where('status', 'active')->count(),
            'revenue_chart'        => $revenueChart,
            'recent_projects'      => Project::where('agency_id', $agencyId)->latest()->take(5)->get(['id', 'name', 'status', 'progress', 'end_date']),
            'upcoming_tasks'       => Task::where('agency_id', $agencyId)->where('due_date', '>=', now())->where('due_date', '<=', now()->addDays(7))->whereNotIn('status', ['done', 'cancelled'])->with('assignee:id,name,avatar')->take(5)->get(),
            'recent_invoices'      => Invoice::where('agency_id', $agencyId)->latest()->take(5)->with('client:id,company_name')->get(['id', 'invoice_number', 'client_id', 'total', 'status', 'due_date']),
        ];
    }
}
