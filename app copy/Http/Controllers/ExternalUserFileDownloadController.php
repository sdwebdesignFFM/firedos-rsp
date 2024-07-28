<?php

namespace App\Http\Controllers;

use App\Models\ExternalUser;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExternalUserFileDownloadController extends Controller
{
    public function __invoke(Request $request, ExternalUser $externalUser, File $file)
    {
        return Storage::download($file->path, $file->name);
    }
}
