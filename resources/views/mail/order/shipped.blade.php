<x-mail::message>
# Your Order Has Been Shipped
It has been shipped and will be delivered to you soon.

## Order Details:
- **Order:** #{{ $order->id }}
- **Status:** <div class="badge green">{{ $order->status }}</div>
- **Order Date:** {{ $order->created_at->format('d/m/Y H:i') }}
- **Shipping Date:** {{ $order->shipped_at->format('d/m/Y H:i') }}

<br>

Thank you for your order. Please let us know if you have any questions or concerns regarding your order.

<x-mail::button :url="$url">
View Order
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
