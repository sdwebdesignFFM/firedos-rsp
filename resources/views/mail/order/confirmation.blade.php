<x-mail::message>
# Enquiry Confirmation

Dear {{ $order->user->name }},

Thank you for your interest in our products and your enquiry "FireDos Insight #{{ $order->id }}".<br>
Enclosed you will find our offer and our General Terms and Conditions.<br>

## Enquiry Details:<hr>

<table>
<tr>
<td><small>Enquiry: #<a href="{{ $url }}">{{ $order->id }}</a></small></td>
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
@if ($order->discount > 0)
<tr>
<td style="text-align: right">Discount/Used Credit:</td>
<td style="text-align: right; width: 20%"> <strong>{{ number_format($order->discount, 2) }}€</strong><br></td>
</tr>
@endif
<tr>
<td style="text-align: right">Order Total:</td>
<td style="text-align: right; width: 20%"> <strong>{{ number_format($order->payableAmount, 2) }}€</strong><br></td>
</tr>
</table>
</small>
<br>

Please do not hesitate to contact us if you have any questions.<br>

<x-mail::button :url="$url">
    View Order
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
