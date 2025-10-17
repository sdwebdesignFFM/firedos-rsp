<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;

class OrderSummaryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return inertia('Products/OrderSummary', [
            'activeOrder' => auth()->user()->activeOrder ?
                OrderResource::make(auth()->user()->activeOrder->load([
                    'orderItems.product',
                    'user.organization.organizationBudgetForCurrentYear',
                ])) : null,
        ]);
    }
}
