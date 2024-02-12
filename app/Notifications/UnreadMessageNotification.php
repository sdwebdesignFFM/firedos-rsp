<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class UnreadMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Collection $messageReads)
    {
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
        return (new MailMessage)
            ->subject('[New Message] You have ' . $this->messageReads->count() . ' unread message(s)')
            ->markdown('mail.conversation.unread-message', [
                'unreadMessagesCount' => $this->messageReads->count(),
                'participants' => $this->messageReads->first()->conversation->participants->where('id', '!=', $notifiable->id),
                'latestMessage' => $this->messageReads->sortByDesc('created_at')
                    ->first()
                    ->message,
                'user' => $notifiable,
                'url' => route('dashboard'),
            ]);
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
