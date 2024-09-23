<x-mail::message>
# New Event Approval Request

A new event has been created by {{ $event->creator->name }} that requires your approval.

You can view the event and approve or reject it by clicking the button below.

Here are the details of the event:

- **Title:** {{ $event->title }}
- **Description:** {{ $event->description }}
- **Starts At:** {{ $event->starts_at->format('l, F j, Y') }} at {{ $event->starts_at->format('h:i A') }}
- **Ends At:** {{ $event->ends_at->format('l, F j, Y') }} at {{ $event->ends_at->format('h:i A') }}

<x-mail::button :url="route('calendars.events.show', [$event->calendar, $event])">
View Event
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
