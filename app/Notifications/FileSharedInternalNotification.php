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
        public File|Folder $shareable,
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
        $subject = $this->sharedBy->name.' shared a '.
            ($this->shareable instanceof File ? 'file' : 'folder').' with you';

        // Determine URL based on shareable type
        if ($this->shareable instanceof File) {
            $parentFolder = $this->shareable->folder;

            // Check if recipient has access to parent folder
            if ($parentFolder && $notifiable->can('view', $parentFolder)) {
                // If they have access to parent, link directly to it
                $url = route('folders.show', $parentFolder);
            } else {
                // Otherwise, link to their "Shared" folder where file will appear
                $sharedFolder = $notifiable->getSharedFolder();
                $url = $sharedFolder ? route('folders.show', $sharedFolder) : route('folders.index');
            }
        } else {
            // Folders link to themselves
            $url = route('folders.show', $this->shareable);
        }

        $message = (new MailMessage)
            ->subject($subject)
            ->markdown('mail.data-storage.file-shared-internal-mail', [
                'shareable' => $this->shareable,
                'sharedBy' => $this->sharedBy,
                'message' => $this->message,
                'fileOrFolder' => $this->shareable instanceof File ? 'File' : 'Folder',
                'fileOrFolderUrl' => $url,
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
