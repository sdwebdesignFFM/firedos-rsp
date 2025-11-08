<x-mail::message>
# Hi {{ $event->creator->name }},

<strong>{{ $invitee->email }}</strong> has changed their response for the event "{{ $event->title }}" on
{{ $event->starts_at->format('l, F j, Y') }} at {{ $event->starts_at->format('h:i A') }}.

**Previous status:** {{ ucfirst($previousStatus->value) }}
**New status:** {{ ucfirst($newStatus->value) }}

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
