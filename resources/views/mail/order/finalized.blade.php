<x-mail::message>
# New Order Finalized

Customer: {{ $order->user->organization->name }}<br>

Order ID: {{ $order->id }}<br>

Order Date: {{ $order->created_at->format('d/m/Y') }}<br>

Order Total: {{ number_format($order->total_price, 2) }}€<br>

Order Status: {{ $order->status }}<br>

<x-mail::button :url="$url">
    View Order
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
