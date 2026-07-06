<?php
namespace App\Services;

use App\Models\User;
use App\Notifications\TaskAssigned;
use App\Notifications\InvoiceCreated;
use App\Notifications\ProjectUpdated;
use App\Notifications\MeetingReminder;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    public function notifyTaskAssigned(User $user, \App\Models\Task $task): void
    {
        $user->notify(new TaskAssigned($task));
    }

    public function notifyInvoiceCreated(\App\Models\Client $client, \App\Models\Invoice $invoice): void
    {
        if ($client->user) {
            $client->user->notify(new InvoiceCreated($invoice));
        }
    }

    public function notifyProjectUpdated(array $members, \App\Models\Project $project): void
    {
        $users = User::whereIn('id', $members)->get();
        Notification::send($users, new ProjectUpdated($project));
    }

    public function notifyMeetingReminder(\App\Models\Meeting $meeting): void
    {
        $attendeeIds = $meeting->attendees()->whereNotNull('user_id')->pluck('user_id');
        $users = User::whereIn('id', $attendeeIds)->get();
        Notification::send($users, new MeetingReminder($meeting));
    }
}
