<?php

namespace App\Http\Controllers;

use App\Actions\RequestDeleteRights;
use App\Models\Folder;

class RequestDeleteRightsController extends Controller
{
    public function __invoke(Folder $folder)
    {
        $this->authorize('view', $folder);

        if (request()->user()->can('delete', $folder)) {
            abort(403, 'You already have delete rights for this folder.');
        }

        RequestDeleteRights::run($folder, request()->user());

        return back()->with('success', 'Anfrage gesendet.');
    }
}
