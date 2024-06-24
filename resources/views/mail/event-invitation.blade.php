<x-mail::message>
# {{ $event->title }}

{!! $event->description !!}

Please let us know if you can attend the event by accepting or declining the invitation.
<x-mail::button :url="$acceptUrl">
    Accept Invitation
</x-mail::button>

<x-mail::button :url="$declineUrl">
    Decline Invitation
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
