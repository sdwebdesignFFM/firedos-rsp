<?php

namespace App\Http\Controllers;

use App\Actions\FileFeed\GetFileFeed;
use App\Http\Resources\FileFeedItemResource;
use Illuminate\Http\Request;

class FileFeedController extends Controller
{
    public function __invoke(Request $request)
    {
        $activities = GetFileFeed::run(
            user: $request->user(),
            activityType: $request->get('activity_type', 'all'),
            limit: $request->get('limit', 20)
        );

        return FileFeedItemResource::collection($activities)
            ->additional([
                'meta' => [
                    'has_more' => $activities->hasMorePages(),
                    'next_cursor' => $activities->nextCursor()?->encode(),
                ],
            ]);
    }
}
