<?php
namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $agency = auth()->user()->agency;

        if (!DB::getSchemaBuilder()->hasTable('audit_logs')) {
            return Inertia::render('Agency/Audit/Index', [
                'logs'  => ['data' => [], 'links' => [], 'from' => 0, 'to' => 0, 'total' => 0],
                'users' => [],
            ]);
        }

        $query = DB::table('audit_logs')
            ->where('audit_logs.agency_id', $agency->id)
            ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
            ->select('audit_logs.*', 'users.name as user_name', 'users.email as user_email');

        if ($request->q)       $query->where('audit_logs.description', 'like', '%' . $request->q . '%');
        if ($request->user_id) $query->where('audit_logs.user_id', $request->user_id);
        if ($request->action)  $query->where('audit_logs.action', $request->action);
        if ($request->model)   $query->where('audit_logs.model_type', $request->model);
        if ($request->from)    $query->where('audit_logs.created_at', '>=', $request->from);
        if ($request->to)      $query->where('audit_logs.created_at', '<=', $request->to . ' 23:59:59');

        $logs = $query->orderByDesc('audit_logs.created_at')->paginate(50)->through(fn($l) => [
            'id'         => $l->id,
            'action'     => $l->action,
            'model_type' => $l->model_type,
            'model_id'   => $l->model_id,
            'model_name' => $l->model_name,
            'changes'    => $l->changes,
            'ip_address' => $l->ip_address,
            'created_at' => $l->created_at,
            'user'       => ['name' => $l->user_name, 'email' => $l->user_email],
        ]);

        $users = User::where('agency_id', $agency->id)->get(['id', 'name']);

        return Inertia::render('Agency/Audit/Index', compact('logs', 'users'));
    }

    public function export()
    {
        $agency = auth()->user()->agency;
        $logs = DB::table('audit_logs')->where('agency_id', $agency->id)->latest()->take(1000)->get();

        $csv  = "التاريخ,المستخدم,العملية,النوع,المعرف\n";
        foreach ($logs as $l) {
            $csv .= implode(',', [$l->created_at, $l->user_id, $l->action, $l->model_type, $l->model_id]) . "\n";
        }

        return response($csv, 200, ['Content-Type' => 'text/csv; charset=utf-8', 'Content-Disposition' => 'attachment; filename="audit-log.csv"']);
    }

    // Static helper to log actions - call from other controllers
    public static function log(string $action, ?string $modelType = null, ?int $modelId = null, ?string $modelName = null, ?array $changes = null): void
    {
        $user = auth()->user();
        if (!$user || !DB::getSchemaBuilder()->hasTable('audit_logs')) return;

        DB::table('audit_logs')->insert([
            'agency_id'  => $user->agency_id,
            'user_id'    => $user->id,
            'action'     => $action,
            'model_type' => $modelType,
            'model_id'   => $modelId,
            'model_name' => $modelName,
            'changes'    => $changes ? json_encode($changes, JSON_UNESCAPED_UNICODE) : null,
            'ip_address' => request()->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
