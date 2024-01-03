<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrUpdateShares;
use App\Http\Requests\ShareRequest;
use App\Models\File;

class FileShareController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ShareRequest $request, File $file)
    {
        $this->authorize('share', $file);

        CreateOrUpdateShares::run(
            shareable: $file,
            users: $request->safe()->shareWithUsers ?? [],
            groups: $request->safe()->shareWithGroups ?? [],
            message: $request->safe()?->message ?? null,
        );

        return back();
    }
}
