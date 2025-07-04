<?php

namespace App\Http\Controllers;

use App\Actions\ZipFiles;
use Illuminate\Http\Request;

class BulkFileDownloadController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'file_ids' => 'required|array',
            'file_ids.*' => 'string|exists:files,id'
        ]);

        try {
            $zipPath = ZipFiles::run($request->file_ids);
            $zipName = basename($zipPath);

            return response()->download($zipPath, $zipName)->deleteFileAfterSend();
        } catch (\Exception $e) {
            return back()->withErrors(['message' => 'Failed to create zip file: ' . $e->getMessage()]);
        }
    }
}
