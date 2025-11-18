<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MediaDeletedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $mediaId,
        public string $judul,
        public string $tipe,
        public ?string $byEmail
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'event' => 'media_deleted',
            'media_id' => $this->mediaId,
            'judul' => $this->judul,
            'tipe' => $this->tipe,
            'by' => $this->byEmail,
            'message' => "Media dihapus: {$this->judul} ({$this->tipe})",
            'url' => route('admin.media.index'),
        ];
    }
}
