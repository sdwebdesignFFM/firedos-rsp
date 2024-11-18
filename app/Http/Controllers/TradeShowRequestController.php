<?php

namespace App\Http\Controllers;

use App\Http\Requests\TradeShowRequestRequest;
use App\Mail\TradeShowRequestCreatedMail;
use App\Models\TradeShowRequest;
use Illuminate\Support\Facades\Mail;

class TradeShowRequestController extends Controller
{
    public function create()
    {
        $this->authorize('create', TradeShowRequest::class);

        return inertia('TradeShowRequest/Create');
    }

    public function store(TradeShowRequestRequest $request)
    {
        dd($request->validated());
        $this->authorize('create', TradeShowRequest::class);

        $tradeShowRequest = TradeShowRequest::create($request->validated());

        Mail::to([
            config('mail.marketing_email_address'),
            config('mail.service_email_address'),
        ])->send(new TradeShowRequestCreatedMail($tradeShowRequest));

        return back();
    }
}
