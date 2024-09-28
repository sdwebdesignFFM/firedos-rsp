<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class GdprController extends Controller
{
    public function index()
    {
        return Inertia::render('Gdpr/Index');
    }

    public function store(Request $request)
    {
        $request->user()
            ->update(['gdpr_accepted_at' => now()]);

        return redirect()->intended(route('dashboard'));
    }
}
