<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfirmOrderRequest;
use App\Http\Requests\DeclineOrderRequest;
use App\Models\Order;

class ConfirmOrderController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function store(ConfirmOrderRequest $request, Order $order)
    {
        $this->authorize('confirm', $order);

        $order->state()->confirm(
            shippingCost: $request->shippingCost,
            offerFiles: $request->file('offerFiles'),
            message: $request->message,
        );

        return back();
    }

    public function destroy(DeclineOrderRequest $request, Order $order)
    {
        $this->authorize('declineOffer', $order);

        $order->state()->declineOffer(
            reason: $request->reason,
        );

        return back();
    }
}
