<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderOfferRequest;
use App\Http\Requests\DeclineOrderRequest;
use App\Models\Order;

class OrderOfferController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function store(OrderOfferRequest $request, Order $order)
    {
        $this->authorize('createOffer', $order);

        $order->state()->createOffer(
            shippingCost: $request->shippingCost,
            offerFiles: $request->file('offerFiles'),
            message: $request->message,
        );

        return back();
    }

    public function accept(Order $order)
    {
        $this->authorize('acceptOffer', Order::class);

        $order->state()->acceptOffer();

        return back();
    }

    public function decline(DeclineOrderRequest $request, Order $order)
    {
        $this->authorize('declineOffer', $order);

        $order->state()->declineOffer(
            reason: $request->reason,
        );

        return back();
    }
}
