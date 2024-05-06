<?php

namespace App\Http\Controllers;

use App\Models\Enums\LocaleType;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request)
    {
        return response()->json([
            'locales' => LocaleType::withLabels(),
        ]);
    }
}
