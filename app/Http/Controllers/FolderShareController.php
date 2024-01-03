<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrUpdateShares;
use App\Http\Requests\ShareRequest;
use App\Models\Folder;

class FolderShareController extends Controller
{
    public function __invoke(ShareRequest $request, Folder $folder)
    {
        $this->authorize('share', $folder);

        CreateOrUpdateShares::run(
            shareable: $folder,
            users: $request->safe()->shareWithUsers ?? [],
            groups: $request->safe()->shareWithGroups ?? [],
            message: $request->safe()?->message ?? null,
        );

        return back();
    }
}
