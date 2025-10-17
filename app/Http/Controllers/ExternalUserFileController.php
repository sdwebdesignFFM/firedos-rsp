<?php

namespace App\Http\Controllers;

use App\Http\Resources\ExternalUserFileResource;
use App\Models\ExternalUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class ExternalUserFileController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $externalUser = ExternalUser::query()
            ->where('token', $request->token)
            ->firstOrFail();

        $externalUserFiles = [];
        $files = $externalUser->files()->get();

        $files->each(function ($file) use (&$externalUserFiles, $externalUser) {
            $externalUserFiles[] = [
                'file' => $file->only([
                    'id', 'name', 'size', 'extension', 'mime_type', 'created_at',
                ]),
                'signedFileRoute' => URL::signedRoute('external-users.files.download', [
                    'externalUser' => $externalUser,
                    'file' => $file,
                ]),
            ];
        });

        return inertia('ExternalUserFile/Index', [
            'externalUser' => $externalUser,
            'externalUserFiles' => ExternalUserFileResource::collection($externalUserFiles),
        ]);
    }
}
