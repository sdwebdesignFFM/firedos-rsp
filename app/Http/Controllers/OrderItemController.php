<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrderItem;
use App\Http\Requests\StoreOrderItemRequest;
use App\Models\OrderItem;
use Illuminate\Http\Request;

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
    public function update(Request $request, OrderItem $orderItem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrderItem $orderItem)
    {
        //
    }
}
