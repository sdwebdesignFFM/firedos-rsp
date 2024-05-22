<x-mail::message>
# Hi {{ $event->creator->name }},

<strong>{{ $invitee->email }}</strong> has accepted your invitation to the event "{{ $event->title }}" on
{{ $event->starts_at->format('l, F j, Y') }} at {{ $event->starts_at->format('h:i A') }}.

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
