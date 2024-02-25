<x-mail::message>
# Order Confirmation

Hello {{ $order->user->name }},<br>

Your order has been confirmed.<br>

Order ID: {{ $order->id }}<br>

Order Date: {{ $order->created_at->format('d/m/Y') }}<br>

Order Total: {{ number_format($order->total_price, 2) }}€<br>

Order Status: {{ $order->status }}<br>

We will notify you when your order is validated and ready for shipping.<br>

<x-mail::button :url="$url">
    View Order
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
