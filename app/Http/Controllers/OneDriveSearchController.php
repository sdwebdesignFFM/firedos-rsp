<?php

namespace App\Http\Controllers;

use App\Http\Resources\OneDriveItemResource;
use App\Services\MicrosoftGraphService;
use Illuminate\Http\Request;

class OneDriveSearchController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, MicrosoftGraphService $microsoftGraphService)
    {
        return OneDriveItemResource::collection(
            $microsoftGraphService
                ->searchDriveItems($request->search)
        );
    }
}
