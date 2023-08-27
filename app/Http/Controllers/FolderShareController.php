<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrUpdateShares;
use App\Http\Requests\FolderShareRequest;
use App\Models\Folder;

class FolderShareController extends Controller
{
    public function __invoke(FolderShareRequest $request, Folder $folder)
    {
        $this->authorize('update', $folder);

        CreateOrUpdateShares::run(
            shareable: $folder,
            users: $request->safe()->shareWithUsers ?? [],
            groups: $request->safe()->shareWithGroups ?? [],
        );

        return back();
    }
}
