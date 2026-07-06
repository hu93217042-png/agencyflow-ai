<?php
namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Models\{User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ChatController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $agency = $user->agency;

        // Get or build conversations from DB (using a simple conversations table concept via json storage)
        $conversations = $this->getUserConversations($user->id, $agency->id);
        $users = User::where('agency_id', $agency->id)->where('id', '!=', $user->id)->where('status', 'active')->get(['id', 'name', 'email', 'job_title', 'avatar']);

        return Inertia::render('Agency/Chat/Index', compact('conversations', 'users'));
    }

    public function createConversation(Request $request)
    {
        $request->validate(['type' => 'required|in:direct,group']);
        $user   = auth()->user();
        $agency = $user->agency;

        if ($request->type === 'direct') {
            $request->validate(['user_id' => 'required|exists:users,id']);
            $convId = 'direct_' . implode('_', array_unique(array_map('strval', [min($user->id, $request->user_id), max($user->id, $request->user_id)])));
            $this->ensureConversation($convId, $agency->id, 'direct', null, [$user->id, $request->user_id]);
        } else {
            $request->validate(['user_ids' => 'required|array|min:1', 'name' => 'required|string|max:100']);
            $convId = 'group_' . $agency->id . '_' . time();
            $members = array_unique(array_merge([$user->id], $request->user_ids));
            $this->ensureConversation($convId, $agency->id, 'group', $request->name, $members);
        }

        return redirect()->route('chat.index')->with('success', 'تم إنشاء المحادثة');
    }

    public function messages(string $conversation)
    {
        $messages = DB::table('chat_messages')
            ->where('conversation_id', $conversation)
            ->join('users', 'chat_messages.sender_id', '=', 'users.id')
            ->select('chat_messages.*', 'users.name as sender_name')
            ->orderBy('chat_messages.created_at', 'asc')
            ->get()
            ->map(fn($m) => [
                'id' => $m->id, 'content' => $m->content,
                'sender_id' => $m->sender_id,
                'sender' => ['name' => $m->sender_name],
                'created_at' => $m->created_at,
                'attachment' => $m->attachment ? json_decode($m->attachment, true) : null,
            ]);

        return response()->json(['messages' => $messages]);
    }

    public function sendMessage(Request $request, string $conversation)
    {
        $request->validate(['content' => 'nullable|string|max:5000']);
        $user = auth()->user();

        $attachment = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('chat-attachments', 'public');
            $attachment = json_encode(['name' => $file->getClientOriginalName(), 'url' => '/storage/' . $path, 'size' => $this->formatSize($file->getSize())]);
        }

        DB::table('chat_messages')->insert([
            'conversation_id' => $conversation,
            'sender_id'       => $user->id,
            'content'         => $request->content ?? '',
            'attachment'      => $attachment,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        DB::table('chat_conversations')->where('id', $conversation)->update(['last_message_at' => now(), 'last_message_preview' => substr($request->content ?? 'ملف', 0, 60)]);

        return response()->json(['ok' => true]);
    }

    private function getUserConversations(int $userId, int $agencyId): array
    {
        if (!DB::getSchemaBuilder()->hasTable('chat_conversations')) return [];

        return DB::table('chat_conversations')
            ->join('chat_participants', 'chat_conversations.id', '=', 'chat_participants.conversation_id')
            ->where('chat_participants.user_id', $userId)
            ->where('chat_conversations.agency_id', $agencyId)
            ->select('chat_conversations.*')
            ->orderByDesc('chat_conversations.last_message_at')
            ->get()
            ->map(function ($c) use ($userId) {
                $participants = DB::table('chat_participants')
                    ->join('users', 'chat_participants.user_id', '=', 'users.id')
                    ->where('chat_participants.conversation_id', $c->id)
                    ->select('users.id', 'users.name', 'users.avatar')
                    ->get()->toArray();

                $unread = DB::table('chat_messages')
                    ->where('conversation_id', $c->id)
                    ->where('sender_id', '!=', $userId)
                    ->where('created_at', '>', DB::table('chat_participants')->where('conversation_id', $c->id)->where('user_id', $userId)->value('last_read_at') ?? '2000-01-01')
                    ->count();

                return [
                    'id' => $c->id, 'name' => $c->name, 'is_group' => (bool) $c->is_group,
                    'participants' => $participants, 'unread_count' => $unread,
                    'last_message_at' => $c->last_message_at,
                    'last_message' => ['content' => $c->last_message_preview ?? ''],
                ];
            })->toArray();
    }

    private function ensureConversation(string $id, int $agencyId, string $type, ?string $name, array $userIds): void
    {
        if (!DB::getSchemaBuilder()->hasTable('chat_conversations')) return;

        $exists = DB::table('chat_conversations')->where('id', $id)->exists();
        if (!$exists) {
            DB::table('chat_conversations')->insert(['id' => $id, 'agency_id' => $agencyId, 'name' => $name, 'is_group' => $type === 'group', 'created_at' => now(), 'updated_at' => now()]);
            foreach ($userIds as $uid) {
                DB::table('chat_participants')->insertOrIgnore(['conversation_id' => $id, 'user_id' => $uid, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    private function formatSize(int $bytes): string
    {
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 1) . ' MB';
    }
}
