<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Invitation $invitation)
    {
        abort_if(!isset($request->status), 403, 'Invalid status');

        if ($request->status === 'accepted') {
            $invitation->accept();
        }

        if ($request->status === 'declined') {
            $invitation->decline();
        }

        return inertia('Calendar/Invitation/Show', [
            'invitation' => $invitation->load('event'),
        ]);
    }
}
