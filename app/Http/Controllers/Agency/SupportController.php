<?php
namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $agency = auth()->user()->agency;

        $query = DB::table('support_tickets')
            ->where('support_tickets.agency_id', $agency->id)
            ->leftJoin('users as reporters', 'support_tickets.reporter_id', '=', 'reporters.id')
            ->leftJoin('users as assignees', 'support_tickets.assignee_id', '=', 'assignees.id')
            ->select('support_tickets.*', 'reporters.name as reporter_name', 'assignees.name as assignee_name');

        if ($request->status) $query->where('support_tickets.status', $request->status);
        if ($request->priority) $query->where('support_tickets.priority', $request->priority);
        if ($request->category) $query->where('support_tickets.category', $request->category);
        if ($request->q) $query->where('support_tickets.subject', 'like', '%' . $request->q . '%');

        $tickets = $query->orderByDesc('support_tickets.created_at')->paginate(20)->through(fn($t) => [
            'id' => $t->id, 'ticket_number' => $t->ticket_number, 'subject' => $t->subject,
            'status' => $t->status, 'priority' => $t->priority, 'category' => $t->category,
            'created_at' => $t->created_at, 'last_reply_at' => $t->last_reply_at,
            'reporter' => ['name' => $t->reporter_name],
            'assignee' => $t->assignee_name ? ['name' => $t->assignee_name] : null,
        ]);

        $stats = [
            'open'        => DB::table('support_tickets')->where('agency_id', $agency->id)->where('status', 'open')->count(),
            'in_progress' => DB::table('support_tickets')->where('agency_id', $agency->id)->where('status', 'in_progress')->count(),
            'resolved'    => DB::table('support_tickets')->where('agency_id', $agency->id)->where('status', 'resolved')->count(),
            'closed'      => DB::table('support_tickets')->where('agency_id', $agency->id)->where('status', 'closed')->count(),
        ];

        return Inertia::render('Agency/Support/Index', compact('tickets', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate(['subject' => 'required|string|max:255', 'category' => 'required|string', 'priority' => 'required|string', 'body' => 'required|string']);
        $agency = auth()->user()->agency;

        $ticketNumber = 'TKT-' . strtoupper(substr(md5(uniqid()), 0, 8));

        if (!DB::getSchemaBuilder()->hasTable('support_tickets')) {
            return back()->with('error', 'جدول التذاكر غير موجود. يرجى تشغيل migrations.');
        }

        $ticketId = DB::table('support_tickets')->insertGetId([
            'agency_id'     => $agency->id,
            'ticket_number' => $ticketNumber,
            'subject'       => $request->subject,
            'category'      => $request->category,
            'priority'      => $request->priority,
            'status'        => 'open',
            'reporter_id'   => auth()->id(),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        DB::table('support_replies')->insert([
            'ticket_id'  => $ticketId,
            'user_id'    => auth()->id(),
            'body'       => $request->body,
            'is_staff'   => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'تم إرسال تذكرة الدعم ' . $ticketNumber);
    }

    public function show(int $id)
    {
        $ticket = DB::table('support_tickets')->where('id', $id)->first();
        if (!$ticket) return response()->json(['error' => 'not found'], 404);

        $replies = DB::table('support_replies')
            ->where('ticket_id', $id)
            ->join('users', 'support_replies.user_id', '=', 'users.id')
            ->select('support_replies.*', 'users.name as user_name')
            ->orderBy('support_replies.created_at')
            ->get()->map(fn($r) => array_merge((array)$r, ['user' => ['name' => $r->user_name]]));

        return response()->json(['ticket' => array_merge((array)$ticket, ['replies' => $replies])]);
    }

    public function update(Request $request, int $id)
    {
        DB::table('support_tickets')->where('id', $id)->update(array_filter(['status' => $request->status, 'assignee_id' => $request->assignee_id, 'updated_at' => now()]));
        return back()->with('success', 'تم تحديث التذكرة');
    }

    public function reply(Request $request, int $id)
    {
        $request->validate(['body' => 'required|string']);
        $user = auth()->user();

        DB::table('support_replies')->insert(['ticket_id' => $id, 'user_id' => $user->id, 'body' => $request->body, 'is_staff' => $user->hasRole('agency-owner') || $user->hasRole('employee'), 'created_at' => now(), 'updated_at' => now()]);
        DB::table('support_tickets')->where('id', $id)->update(['last_reply_at' => now(), 'status' => 'in_progress', 'updated_at' => now()]);

        return back()->with('success', 'تم إرسال الرد');
    }
}
