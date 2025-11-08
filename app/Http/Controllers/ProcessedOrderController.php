<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProcessOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class ProcessedOrderController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Order::class);

        $validated = $this->validate($request, [
            'q' => 'nullable|string',
            'limit' => 'nullable|integer',
        ]);

        $results = QueryBuilder::for(Order::class)
            ->with([
                'user.organization',
                'orderItems.product.media',
            ])
            ->when($request->q, function ($query, $value) {
                $query->search($value);
            })
            ->withoutDrafts()
            ->orderBy('updated_at', 'desc')
            ->paginate($validated['limit'] ?? 10);

        return OrderResource::collection($results);
    }

    public function store(ProcessOrderRequest $request, Order $order)
    {
        $this->authorize('process', $order);

        $order->state()->processOrder(
            documents: $request->file('documents'),
        );

        return back();
    }

    public function destroy(Order $order)
    {
        $this->authorize('delete', $order);

        $order->state()->cancel();

        return response()->json(['message' => 'Order deleted successfully']);
    }
}
