<?php

namespace App\Http\Controllers;

use App\Models\File;

class FileDownloadController extends Controller
{
    public function __invoke(File $file)
    {
        return response()->download(storage_path('/app/' . $file->path), $file->name);
    }
}
