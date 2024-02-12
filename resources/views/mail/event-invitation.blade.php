<x-mail::message>
# {{ $event->title }}

{!! $event->description !!}

<x-mail::button :url="''">
Accept Invitation
</x-mail::button>

<x-mail::button :url="''">
Decline Invitation
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
