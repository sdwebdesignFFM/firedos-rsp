<?php

namespace App\Http\Controllers;

use App\Actions\Survey\ParseFormsUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParseFormsUrlController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'url' => ['required', 'string', 'url'],
        ]);

        $url = $request->input('url');

        if (! ParseFormsUrl::isValidFormsUrl($url)) {
            return response()->json([
                'error' => 'Invalid Microsoft Forms URL. Please provide a URL from forms.office.com, forms.microsoft.com, or forms.cloud.microsoft.',
            ], 422);
        }

        return response()->json(ParseFormsUrl::run($url));
    }
}
