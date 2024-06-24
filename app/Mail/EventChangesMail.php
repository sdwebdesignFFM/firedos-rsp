<?php

namespace App\Mail;

use App\Models\CalendarEvent;
use App\Models\Enums\InvitationStatus;
use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;
use Spatie\IcalendarGenerator\Enums\ParticipationStatus;

class EventChangesMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public CalendarEvent $event, public Invitation $invitation)
    {
        $this->createICalAttachment();
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->event->title,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.event-changes',
            with: [
                'invitee' => $this->invitation->invitee,
                'event' => $this->event,
                'acceptUrl' => $this->createSignedAcceptUrl(),
                'declineUrl' => $this->createSignedDeclineUrl()
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->createICalAttachment(), 'event.ics'),
        ];
    }

    public function createICalAttachment(): string
    {
        return Calendar::create()
            ->event(Event::create()
                ->name($this->event->title)
                ->description($this->event->description ?? '')
                ->attendee(
                    email: $this->invitation->invitee->email,
                    participationStatus: ParticipationStatus::needs_action(),
                    requiresResponse: true
                )
                ->startsAt($this->event->starts_at)
                ->endsAt($this->event->ends_at))
            ->get();
    }

    private function createSignedAcceptUrl(): string
    {
        return URL::temporarySignedRoute(
            'invitations.accept',
            $this->event->starts_at,
            [
                'invitation' => $this->invitation->id,
                'status' => InvitationStatus::ACCEPTED->value
            ]
        );
    }

    private function createSignedDeclineUrl(): string
    {
        return URL::temporarySignedRoute(
            'invitations.accept',
            $this->event->starts_at,
            [
                'invitation' => $this->invitation->id,
                'status' => InvitationStatus::DECLINED->value
            ]
        );
    }
}
