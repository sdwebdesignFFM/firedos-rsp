<?php

namespace App\Http\Controllers;

use App\Actions\ZipFiles;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BulkFileDownloadController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'file_ids' => 'required|array',
            'file_ids.*' => 'string|exists:files,id'
        ]);

        // Load files with necessary relationships
        $files = File::whereIn('id', $request->file_ids)
            ->with(['folder', 'owner'])
            ->get();

        // Check authorization for each file
        $unauthorizedFiles = $files->filter(function ($file) use ($request) {
            return !$request->user()->canViewFile($file);
        });

        abort_if($unauthorizedFiles->isNotEmpty(), 403, 'You do not have permission to download some of the selected files.');

        // Check total size limit (e.g., 500MB)
        $totalSize = $files->sum('size');
        $maxSize = 500 * 1024 * 1024; // 500MB

        abort_if($totalSize > $maxSize, 413, 'The total size of selected files exceeds the maximum allowed size of 500MB.');

        try {
            $zipPath = ZipFiles::run($files);
            $zipName = 'files_' . now()->format('Y-m-d_His') . '.zip';

            return response()->download($zipPath, $zipName)->deleteFileAfterSend();
        } catch (\Exception $e) {
            report($e);
            return back()->withErrors(['message' => 'Failed to create download archive.']);
        }
    }
}
