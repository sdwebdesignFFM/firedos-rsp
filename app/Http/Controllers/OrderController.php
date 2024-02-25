<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrderAddress;
use App\Events\OrderFinalized;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Enums\AddressType;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function store(StoreOrderRequest $request)
    {
        $activeOrder = $request->user()->activeOrder;
        $this->authorize('update', $activeOrder);

        CreateOrderAddress::run($request, $activeOrder);

        $activeOrder->state()->finalize();

        OrderFinalized::dispatch($activeOrder);

        return to_route('orders.show', $activeOrder->id);
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        return inertia('Order/Show', [
            'order' => OrderResource::make($order->load([
                'billingAddress',
                'shippingAddress',
                'orderItems.product',
                'user.organization'
            ])),
        ]);
    }
}
