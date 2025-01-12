<?php

namespace App\Http\Controllers;

use App\Http\Requests\GdprRequest;
use Inertia\Inertia;

class GdprController extends Controller
{
    public function index()
    {
        return Inertia::render('Gdpr/Index');
    }

    public function store(GdprRequest $request)
    {
        $request->user()
            ->update(['gdpr_accepted_at' => now()]);

        return redirect()->intended(route('dashboard'));
    }
}
