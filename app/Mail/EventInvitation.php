<?php

namespace App\Mail;

use App\Models\CalendarEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;
use Spatie\IcalendarGenerator\Enums\ParticipationStatus;

class EventInvitation extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public CalendarEvent $event, public string $recipient)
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
            markdown: 'mail.event-invitation',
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
                    email: $this->recipient,
                    participationStatus: ParticipationStatus::needs_action(),
                    requiresResponse: true
                )
                ->startsAt($this->event->starts_at)
                ->endsAt($this->event->ends_at))
            ->get();
    }
}
