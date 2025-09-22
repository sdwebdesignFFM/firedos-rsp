<?php

namespace App\Http\Controllers;

use App\Http\Requests\TradeShowRequestRequest;
use App\Mail\TradeShowRequestCreatedMail;
use App\Models\TradeShowRequest;
use App\DTO\TradeShowRequestDTO;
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
        $this->authorize('create', TradeShowRequest::class);

        Mail::to([
            config('mail.marketing_email_address'),
            config('mail.service_email_address'),
            auth()->user()->email,
        ])->send(new TradeShowRequestCreatedMail(
            TradeShowRequestDTO::fromArray($request->validated())
        ));

        return back();
    }
}
