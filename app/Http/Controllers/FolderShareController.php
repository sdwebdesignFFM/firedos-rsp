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
            userShares: $request->safe()->userShares ?? [],
            groupShares: $request->safe()->groupShares ?? [],
            sharedBy: $request->user(),
            message: $request->safe()?->message ?? null,
        );

        return back();
    }
}
