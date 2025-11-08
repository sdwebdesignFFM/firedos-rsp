<?php

namespace App\Http\Controllers;

use App\Models\Enums\InvitationStatus;
use App\Models\Invitation;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function show(Request $request, Invitation $invitation)
    {
        return inertia('Calendar/Invitation/Show', [
            'invitation' => $invitation->load(['event' => fn ($q) => $q->withoutGlobalScopes()]),
        ]);
    }

    public function update(Request $request, Invitation $invitation)
    {
        abort_if(! isset($request->status), 403, 'Invalid status');

        $isStatusChange = $invitation->invitation_status !== InvitationStatus::PENDING;

        if ($request->status === 'accepted') {
            $isStatusChange ? $invitation->changeToAccepted() : $invitation->accept();
        }

        if ($request->status === 'declined') {
            $isStatusChange ? $invitation->changeToDeclined() : $invitation->decline();
        }

        return back();
    }
}
