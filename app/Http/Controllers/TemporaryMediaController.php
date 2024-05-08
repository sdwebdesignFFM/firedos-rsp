<?php

namespace App\Http\Controllers;

use App\Http\Requests\TemporaryMediaRequest;
use App\Http\Resources\TemporaryMediaResource;
use App\Models\TemporaryMedia;

class TemporaryMediaController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(TemporaryMediaRequest $request)
    {
        $temp = TemporaryMedia::create([
            'draft_id' => $request->draftId,
        ]);

        if ($request->hasFile('image')) {
            $temp->addMediaFromRequest('image')
                ->toMediaCollection('image', 'do_public');
        }

        if ($request->hasFile('other_file')) {
            $temp->addMediaFromRequest('other_file')
                ->toMediaCollection('other_file');
        }

        return TemporaryMediaResource::make($temp->load('media'));
    }
}
