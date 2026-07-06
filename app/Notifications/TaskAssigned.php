<?php
namespace App\Notifications;
use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class TaskAssigned extends Notification implements ShouldQueue {
    use Queueable;
    public function __construct(public Task $task) {}
    public function via(object $notifiable): array { return ['mail', 'database']; }
    public function toMail(object $notifiable): MailMessage {
        return (new MailMessage)
            ->subject('مهمة جديدة: '.$this->task->title)
            ->greeting('مرحباً '.$notifiable->name)
            ->line('تم تعيين مهمة جديدة لك: '.$this->task->title)
            ->line('الأولوية: '.$this->task->priority)
            ->action('عرض المهمة', url('/tasks/'.$this->task->id))
            ->line('شكراً لاستخدامك AgencyFlow AI');
    }
    public function toArray(object $notifiable): array {
        return [
            'title'   => 'مهمة جديدة: '.$this->task->title,
            'type'    => 'task_assigned',
            'task_id' => $this->task->id,
            'priority'=> $this->task->priority,
        ];
    }
}
