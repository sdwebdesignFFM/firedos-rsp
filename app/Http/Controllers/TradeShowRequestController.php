<?php

namespace App\Http\Controllers;

use App\Http\Requests\TradeShowRequestRequest;

class TradeShowRequestController extends Controller
{
    public function create()
    {
        return inertia('TradeShowRequest/Create');
    }

    public function store(TradeShowRequestRequest $request)
    {
        return back();
    }
}
