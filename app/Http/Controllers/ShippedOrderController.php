<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShippedOrderRequest;
use App\Models\Order;

class ShippedOrderController extends Controller
{
    public function __invoke(ShippedOrderRequest $request, Order $order)
    {
        $this->authorize('ship', $order);

        $order->state()->ship(
            invoices: $request->file('invoices'),
            shippingDocuments: $request->file('shippingDocuments'),
            shippingDate: $request->date('shippingDate'),
        );

        return back();
    }
}
