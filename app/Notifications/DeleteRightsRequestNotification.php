<?php

namespace App\Notifications;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DeleteRightsRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Folder $folder,
        public User $requester
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->markdown('mail.data-storage.delete-rights-request-notification', [
                'folder' => $this->folder,
                'requester' => $this->requester,
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}
