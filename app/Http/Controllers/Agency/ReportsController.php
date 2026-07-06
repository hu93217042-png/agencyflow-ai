<?php
namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Models\{Client, Invoice, Project, Task, TimeEntry, User};
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $agency   = auth()->user()->agency;
        $agencyId = $agency->id;
        $period   = $request->get('period', 'this_month');
        [$from, $to] = $this->getDateRange($period, $request);

        // Revenue chart (12 months)
        $revenueByMonth = Invoice::where('agency_id', $agencyId)
            ->where('status', 'paid')
            ->whereYear('paid_at', now()->year)
            ->select(DB::raw('MONTH(paid_at) as month'), DB::raw('SUM(total) as current'))
            ->groupBy('month')->pluck('current', 'month')->toArray();

        $prevRevenueByMonth = Invoice::where('agency_id', $agencyId)
            ->where('status', 'paid')
            ->whereYear('paid_at', now()->year - 1)
            ->select(DB::raw('MONTH(paid_at) as month'), DB::raw('SUM(total) as prev'))
            ->groupBy('month')->pluck('prev', 'month')->toArray();

        $chart = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart[] = ['month' => $m, 'current' => $revenueByMonth[$m] ?? 0, 'prev' => $prevRevenueByMonth[$m] ?? 0];
        }

        $totalRevenue    = Invoice::where('agency_id', $agencyId)->where('status', 'paid')->whereBetween('paid_at', [$from, $to])->sum('total');
        $prevRevenue     = Invoice::where('agency_id', $agencyId)->where('status', 'paid')->whereBetween('paid_at', [(clone $from)->subMonth(), (clone $to)->subMonth()])->sum('total');
        $revenueChange   = $prevRevenue > 0 ? round((($totalRevenue - $prevRevenue) / $prevRevenue) * 100, 1) : 0;

        // Top clients by revenue
        $topClients = Invoice::where('invoices.agency_id', $agencyId)->where('invoices.status', 'paid')
            ->join('clients', 'invoices.client_id', '=', 'clients.id')
            ->select('clients.id', 'clients.company_name as name', DB::raw('SUM(invoices.total) as revenue'))
            ->groupBy('clients.id', 'clients.company_name')
            ->orderByDesc('revenue')->take(5)->get()->toArray();

        // Projects stats
        $projectStats = [
            'total'     => Project::where('agency_id', $agencyId)->count(),
            'active'    => Project::where('agency_id', $agencyId)->where('status', 'active')->count(),
            'completed' => Project::where('agency_id', $agencyId)->where('status', 'completed')->count(),
            'on_hold'   => Project::where('agency_id', $agencyId)->where('status', 'on_hold')->count(),
            'planning'  => Project::where('agency_id', $agencyId)->where('status', 'planning')->count(),
        ];

        // Tasks stats
        $taskStats = [
            'total'           => Task::where('agency_id', $agencyId)->count(),
            'completed'       => Task::where('agency_id', $agencyId)->where('status', 'done')->count(),
            'in_progress'     => Task::where('agency_id', $agencyId)->where('status', 'in_progress')->count(),
            'overdue'         => Task::where('agency_id', $agencyId)->where('due_date', '<', now())->whereNotIn('status', ['done', 'cancelled'])->count(),
            'critical'        => Task::where('agency_id', $agencyId)->where('priority', 'critical')->count(),
            'high'            => Task::where('agency_id', $agencyId)->where('priority', 'high')->count(),
            'medium'          => Task::where('agency_id', $agencyId)->where('priority', 'medium')->count(),
            'low'             => Task::where('agency_id', $agencyId)->where('priority', 'low')->count(),
            'completion_rate' => Task::where('agency_id', $agencyId)->count() > 0
                ? round(Task::where('agency_id', $agencyId)->where('status', 'done')->count() / Task::where('agency_id', $agencyId)->count() * 100)
                : 0,
        ];

        // Team performance
        $teamPerformance = User::where('agency_id', $agencyId)->where('status', 'active')
            ->get()->map(function ($u) use ($agencyId, $from, $to) {
                $tasksDone  = Task::where('assigned_to', $u->id)->where('status', 'done')->count();
                $hoursRaw   = TimeEntry::where('user_id', $u->id)->whereBetween('started_at', [$from, $to])->sum('duration_seconds');
                $hours      = round($hoursRaw / 3600, 1);
                $totalTasks = Task::where('assigned_to', $u->id)->whereNotNull('due_date')->count();
                $onTime     = $totalTasks > 0 ? round(Task::where('assigned_to', $u->id)->where('status', 'done')->whereColumn('completed_at', '<=', 'due_date')->count() / $totalTasks * 100) : 100;
                return ['name' => $u->name, 'role' => $u->job_title ?? 'موظف', 'tasks_done' => $tasksDone, 'hours' => $hours, 'on_time' => $onTime, 'cost' => round($hours * ($u->hourly_rate ?? 0))];
            })->toArray();

        // Invoice stats
        $invoiceStats = [
            'total'   => Invoice::where('agency_id', $agencyId)->whereBetween('created_at', [$from, $to])->sum('total'),
            'paid'    => Invoice::where('agency_id', $agencyId)->where('status', 'paid')->whereBetween('created_at', [$from, $to])->sum('total'),
            'pending' => Invoice::where('agency_id', $agencyId)->whereIn('status', ['sent', 'partially_paid'])->selectRaw('SUM(total - amount_paid)')->value('SUM(total - amount_paid)') ?? 0,
            'overdue' => Invoice::where('agency_id', $agencyId)->where('status', 'overdue')->selectRaw('SUM(total - amount_paid)')->value('SUM(total - amount_paid)') ?? 0,
        ];

        // Recent activity
        $activity = \App\Models\AiLog::where('agency_id', $agencyId)->latest()->take(10)->get()->map(fn($a) => [
            'id' => $a->id, 'title' => 'استخدام AI: ' . $a->feature, 'user' => auth()->user()->name,
            'time' => $a->created_at->diffForHumans(), 'type' => 'AI', 'icon' => '🤖', 'bg' => 'bg-purple-100', 'badge' => 'badge-purple',
        ])->toArray();

        return Inertia::render('Agency/Reports/Index', [
            'revenue'  => ['total' => $totalRevenue, 'change' => $revenueChange, 'chart' => $chart],
            'projects' => $projectStats,
            'tasks'    => $taskStats,
            'team'     => $teamPerformance,
            'clients'  => $topClients,
            'invoices' => $invoiceStats,
            'activity' => $activity,
        ]);
    }

    public function export(Request $request)
    {
        $agency   = auth()->user()->agency;
        $period   = $request->get('period', 'this_month');
        [$from, $to] = $this->getDateRange($period, $request);

        $data  = "تقرير AgencyFlow AI - {$agency->name}\n";
        $data .= "الفترة: {$from->format('Y-m-d')} إلى {$to->format('Y-m-d')}\n\n";
        $data .= "إجمالي الإيرادات: " . Invoice::where('agency_id', $agency->id)->where('status', 'paid')->whereBetween('paid_at', [$from, $to])->sum('total') . "\n";
        $data .= "المشاريع النشطة: " . Project::where('agency_id', $agency->id)->where('status', 'active')->count() . "\n";
        $data .= "المهام المكتملة: " . Task::where('agency_id', $agency->id)->where('status', 'done')->count() . "\n";

        return response($data, 200, ['Content-Type' => 'text/plain; charset=utf-8', 'Content-Disposition' => 'attachment; filename="report.txt"']);
    }

    private function getDateRange(string $period, Request $request): array
    {
        return match ($period) {
            'this_month'   => [now()->startOfMonth(), now()->endOfMonth()],
            'last_month'   => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
            'this_quarter' => [now()->startOfQuarter(), now()->endOfQuarter()],
            'this_year'    => [now()->startOfYear(), now()->endOfYear()],
            'last_year'    => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
            'custom'       => [
                \Carbon\Carbon::parse($request->from ?? now()->startOfMonth()),
                \Carbon\Carbon::parse($request->to ?? now()),
            ],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };
    }
}
