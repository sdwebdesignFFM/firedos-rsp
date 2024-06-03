<?php

namespace App\Http\Controllers;

use App\Http\Requests\TradeShowRequestRequest;
use App\Models\Enums\RoleType;
use App\Models\TradeShowRequest;
use App\Models\User;
use App\Notifications\TradeShowRequestCreatedNotification;

class TradeShowRequestController extends Controller
{
    public function create()
    {
        return inertia('TradeShowRequest/Create');
    }

    public function store(TradeShowRequestRequest $request)
    {
        // TODO write a test for this
        $tradeShowRequest = TradeShowRequest::create($request->validated());
        $admins = User::role([RoleType::ADMIN, RoleType::STAFF])->get();

        $admins->each->notify(new TradeShowRequestCreatedNotification($tradeShowRequest));

        return back();
    }
}
