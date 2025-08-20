<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Task;

class TaskChangedNotification extends Notification
{
    use Queueable;

    protected $action;
    protected $task;
    /**
     * Create a new notification instance.
     */
    public function __construct($action, Task $task)
    {
        $this->action = $action;
        $this->task = $task;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject("Task {$this->action}")
            ->greeting("Hello " . $notifiable->name)
            ->line("A task was {$this->action}.")
            ->line("Title: {$this->task->title}")
            ->line("Due Date: {$this->task->due_date}")
            ->line("Description: {$this->task->description}");

        if ($this->task->attachment) {
            $filePath = storage_path('app/public/' . $this->task->attachment);
            if (file_exists($filePath)) {
                $mail->attach($filePath);
            }
        }

        return $mail->line('Thank you for using our app!');
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
