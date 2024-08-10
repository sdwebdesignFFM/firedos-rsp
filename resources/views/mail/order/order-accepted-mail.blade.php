<x-mail::message>
# Offer For Order #{{ $order->id }} Accepted

## Customer Details:
- **Name:** {{ $order->user->name }}
- **Email:** {{ $order->user->email }}
- **Organization:** {{ $order->user->organization->name }}

<x-mail::button :url="''">
View Order
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
