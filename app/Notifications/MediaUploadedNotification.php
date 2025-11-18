<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MediaUploadedNotification extends Notification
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
            'event' => 'media_uploaded',
            'media_id' => $this->mediaId,
            'judul' => $this->judul,
            'tipe' => $this->tipe,
            'by' => $this->byEmail,
            'message' => "Media baru diunggah: {$this->judul} ({$this->tipe})",
            'url' => route('admin.media.index'),
        ];
    }
}
