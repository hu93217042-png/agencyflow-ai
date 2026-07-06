<?php
namespace App\Notifications;
use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class ProjectUpdated extends Notification implements ShouldQueue {
    use Queueable;
    public function __construct(public Project $project) {}
    public function via(object $notifiable): array { return ['database']; }
    public function toArray(object $notifiable): array {
        return [
            'title'      => 'تحديث المشروع: '.$this->project->name,
            'type'       => 'project_updated',
            'project_id' => $this->project->id,
            'status'     => $this->project->status,
        ];
    }
}
