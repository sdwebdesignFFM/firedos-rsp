<x-mail::message>
# Offer Declined

## Reason for Decline:
<x-mail::panel>
{{ $reason }}
</x-mail::panel>

<x-mail::button :url="''">
View Order
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
