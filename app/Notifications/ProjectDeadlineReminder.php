<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectDeadlineReminder extends Notification
{
    use Queueable;

    public function __construct(public Project $project)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Project deadline reminder: ' . $this->project->title)
            ->greeting('Hi ' . ($notifiable->name ?? 'there'))
            ->line('Your project "' . $this->project->title . '" has an upcoming deadline.')
            ->line('Deadline: ' . optional($this->project->deadline)?->toDateString())
            ->line('Current progress: ' . $this->project->progress_percentage . '%')
            ->line('Please review your tasks and ensure you are on track.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'deadline' => optional($this->project->deadline)?->toDateString(),
        ];
    }
}
