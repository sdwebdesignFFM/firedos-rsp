<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function __invoke()
    {
        return inertia('Billing/Index', [
            'orders' => OrderResource::collection(auth()->user()->orders()->with('orderItems.product')->get()),
        ]);
    }
}
