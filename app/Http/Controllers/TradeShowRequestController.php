<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TradeShowRequestController extends Controller
{
    public function create()
    {
        return inertia('TradeShowRequest/Create');
    }

    public function store(Request $request)
    {
        dd($request->all());
        return back();
    }
}
