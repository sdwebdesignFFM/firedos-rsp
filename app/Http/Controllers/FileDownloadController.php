<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Support\Facades\Storage;

class FileDownloadController extends Controller
{
    public function __invoke(File $file)
    {
        return Storage::download($file->path, $file->name);
    }
}
