<x-mail::message>
# Invitation to the Event {{ $event->title }}
</br></br>
Dear {{ $invitee->name }},

We are delighted to invite you to the <strong>{{ $event->title }}</strong> event, which will soon take place in <strong>{{ $event->location }}</strong>.</br>

## Event Details:

@if ($event->is_all_day && $event->starts_at->isSameDay($event->ends_at))
    Date: {{ $event->starts_at->format('Y-m-d') }}
    Time: {{ $event->starts_at->format('H:i') }} - {{ $event->ends_at->format('H:i') }}
@elseif($event->is_all_day)
    Date: {{ $event->starts_at->format('Y-m-d') }} - {{ $event->ends_at->format('Y-m-d') }}
@else
    Date: {{ $event->starts_at->format('Y-m-d') }}
    Time: {{ $event->starts_at->format('H:i') }} - {{ $event->ends_at->format('H:i') }}
@endif
@if($event->location)
    Venue: {{ $event->location }}
@endif

@if ($event->description)
Additional Informations:

{!! $event->description !!}</br>
@endif

Please confirm your attendance by clicking the appropriate button below.</br>
<table style="width: 100%">
<tr>
<td style="width: 50%">
<x-mail::button :url="$acceptUrl" color="success">
Accept Invitation
</x-mail::button></td>
<td style="width: 50%">
<x-mail::button :url="$declineUrl" color="error">
Decline Invitation
</x-mail::button>
</td>
</tr>
</table>

Best Regards,<br>
{{ config('app.name') }}
</x-mail::message>
