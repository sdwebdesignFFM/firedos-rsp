<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrderItem;
use App\Http\Requests\StoreOrderItemRequest;
use App\Http\Requests\UpdateOrderItemRequest;
use App\Models\OrderItem;

class OrderItemController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderItemRequest $request)
    {
        $orderItem = CreateOrderItem::run(
            productId: $request->safe()->productId,
            quantity: $request->safe()->quantity
        );

        return back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderItemRequest $request, OrderItem $orderItem)
    {
        if ($request->has('quantity') && $request->safe()->quantity > 0) {
            $orderItem->update([
                'quantity' => $request->safe()->quantity,
            ]);
        } else {
            $orderItem->delete();
        }

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrderItem $orderItem)
    {
        $orderItem->delete();

        return back();
    }
}
