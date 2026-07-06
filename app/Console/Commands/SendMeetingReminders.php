<?php
namespace App\Console\Commands;
use App\Models\Meeting;
use App\Services\NotificationService;
use Illuminate\Console\Command;
class SendMeetingReminders extends Command {
    protected $signature = 'meetings:send-reminders';
    protected $description = 'Send reminders for upcoming meetings';
    public function __construct(private NotificationService $ns) { parent::__construct(); }
    public function handle(): void {
        $meetings = Meeting::where('status','scheduled')
            ->where('reminder_sent',false)
            ->whereBetween('starts_at',[now()->addMinutes(25),now()->addMinutes(35)])
            ->get();
        foreach ($meetings as $meeting) {
            $this->ns->notifyMeetingReminder($meeting);
            $meeting->update(['reminder_sent'=>true]);
        }
        $this->info("Sent reminders for {$meetings->count()} meetings.");
    }
}
