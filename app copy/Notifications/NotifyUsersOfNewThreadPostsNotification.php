<?php

namespace App\Notifications;

use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotifyUsersOfNewThreadPostsNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public ForumThread $forumThread, public ForumPost $forumPost)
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
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New post in ' . $this->forumThread->title)
            ->markdown('mail.forum.thread.new-post', [
                'notifiable' => $notifiable,
                'forumThread' => $this->forumThread,
                'forumPost' => $this->forumPost,
                'excerpt' => substr(strip_tags($this->forumPost->body), 0, 100),
                'url' => route('threads.show', $this->forumThread),
                'unsubscribeUrl' => route('threads.show', $this->forumThread) . '?unsubscribe=' . $notifiable->id,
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
