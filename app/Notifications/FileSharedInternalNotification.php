<?php

namespace App\Notifications;

use App\Models\File;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FileSharedInternalNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public File | Folder $shareable,
        public User $sharedBy,
        public ?string $message
    ) {
        //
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
    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->sharedBy->name . ' shared a ' .
            ($this->shareable instanceof File ? 'file' : 'folder') . ' with you';

        $message = (new MailMessage)
            ->subject($subject)
            ->markdown('mail.data-storage.file-shared-internal-mail', [
                'shareable' => $this->shareable,
                'sharedBy' => $this->sharedBy,
                'message' => $this->message,
                'fileOrFolder' => $this->shareable instanceof File ? 'File' : 'Folder',
                'fileOrFolderUrl' => $this->shareable instanceof File
                    ? route('folders.index')
                    : route('folders.show', $this->shareable),
            ]);

        if ($this->shareable instanceof Folder) {
            $message->line('This folder and all its contents have been shared with you.');
        }

        return $message;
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
