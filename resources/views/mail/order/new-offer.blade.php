<x-mail::message>
# Your order has a new offer

Hello {{ $order->user->name }},

your order has been processed and we have a new offer for you.<br>

Attached you will find the offer as a PDF file.<br>

<x-mail::panel>
{{ $message }}
</x-mail::panel>

## Order Details:<hr>

<table>
<tr>
<td><small>Order: #<a href="{{ $url }}">{{ $order->id }}</a></small></td>
</tr>
<tr><td><small>Status:</small> <div class="badge yellow">{{ $order->status }}</div></td></tr>
<tr><td><small>Ordered on: {{ $order->created_at->format('d/m/Y H:i') }}</small></td></tr>
</table>
<br>

<table style="width: 100%; border-spacing: 0 1rem">
@foreach ($order->orderItems as $item)
<tr>
<td style="width: 33%; padding-right:1rem"><img src="{{ isset($item->product?->getMedia('featured')[0]) ? $item->product->getMedia('featured')[0]->getUrl() : '' }}" alt="" style="border: 1px solid #ddd; width: 100%; height:auto"></td>
<td style="width: 33%; vertical-align: top; padding-right:1rem">
    <div>
        <div><small>Article No.: {{ $item->product->erp_id }}</small></div>
        <div><strong>{{ $item->quantity }}x {{ $item->product->name }}</strong></div>
    </div>
</td>
<td style="width: 33%; text-align: right; vertical-align: top">
<div>
<strong style="display: block">EUR {{ number_format($item->price_at_time_of_purchase * $item->quantity, 2) }}</strong>
<small style="display: block">(EUR {{ number_format($item->price_at_time_of_purchase, 2) }} each)</small>
</div>
</td>
</tr>
@endforeach
</table>
<hr>

<small>
<table style="width: 100%">
<tr>
<td style="text-align: right">Subtotal:</td>
<td style="text-align: right; width: 20%"> <strong>{{ number_format($order->total_price, 2) }}€</strong><br></td>
</tr>
<tr>
<td style="text-align: right">Discount:</td>
<td style="text-align: right; width: 20%"> <strong>{{ number_format($order->discount, 2) }}€</strong><br></td>
</tr>
<tr>
<td style="text-align: right">Shipping:</td>
<td style="text-align: right; width: 20%"> <strong>{{ number_format($order->shipping_cost, 2) }}€</strong><br></td>
</tr>
<tr>
<td style="text-align: right">Order Total:</td>
<td style="text-align: right; width: 20%"> <strong>{{ number_format($order->total_price + $order->shipping_cost - $order->discount, 2) }}€</strong><br></td>
</tr>
</table>
</small>
<br>

Please let us know if you would like to accept the offer.<br>

<x-mail::button :url="$url">
    View Order
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
