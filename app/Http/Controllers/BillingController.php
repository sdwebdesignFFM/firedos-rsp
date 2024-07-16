<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function __invoke()
    {
        return inertia('Billing/Index', [
            'orders' => OrderResource::collection(
                auth()->user()
                    ->orders()
                    ->withoutDrafts()
                    ->with('orderItems.product')
                    ->orderByDesc('created_at')
                    ->get()
            ),
        ]);
    }
}
