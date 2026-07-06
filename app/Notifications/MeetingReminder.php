<?php
namespace App\Notifications;
use App\Models\Meeting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class MeetingReminder extends Notification implements ShouldQueue {
    use Queueable;
    public function __construct(public Meeting $meeting) {}
    public function via(object $notifiable): array { return ['mail', 'database']; }
    public function toMail(object $notifiable): MailMessage {
        return (new MailMessage)
            ->subject('تذكير: اجتماع قادم - '.$this->meeting->title)
            ->greeting('مرحباً '.$notifiable->name)
            ->line('لديك اجتماع قادم: '.$this->meeting->title)
            ->line('الوقت: '.$this->meeting->starts_at->format('Y-m-d H:i'))
            ->when($this->meeting->meeting_url, fn($m)=>$m->action('انضم للاجتماع', $this->meeting->meeting_url))
            ->line('شكراً لاستخدامك AgencyFlow AI');
    }
    public function toArray(object $notifiable): array {
        return [
            'title'      => 'تذكير اجتماع: '.$this->meeting->title,
            'type'       => 'meeting_reminder',
            'meeting_id' => $this->meeting->id,
            'starts_at'  => $this->meeting->starts_at,
        ];
    }
}
