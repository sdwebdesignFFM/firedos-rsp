<x-mail::message>
# Offer For Order #{{ $order->id }} Declined

## Customer Details:
- **Name:** {{ $order->user->name }}
- **Email:** {{ $order->user->email }}
- **Organization:** {{ $order->user->organization->name }}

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
