<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UserUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $userId,
        public string $email,
        public string $action, // toggle_admin | toggle_active
        public ?string $byEmail
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $msg = $this->action === 'toggle_admin'
            ? "Perubahan role admin untuk {$this->email}"
            : "Perubahan status aktif untuk {$this->email}";

        return [
            'event' => 'user_updated',
            'user_id' => $this->userId,
            'email' => $this->email,
            'action' => $this->action,
            'by' => $this->byEmail,
            'message' => $msg,
            'url' => route('admin.users.index'),
        ];
    }
}
