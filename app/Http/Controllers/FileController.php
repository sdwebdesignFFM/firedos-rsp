<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Http\Requests\UpdateFileRequest;
use App\Models\File;

class FileController extends Controller
{
    public function update(UpdateFileRequest $request, File $file)
    {
        $this->authorize('update', $file);

        $file->update([
            'name' => Str::of($request->safe()->name)
                ->beforeLast('.')
                ->append('.', $file->extension),
            'folder_id' => $request->safe()->folderId ?? $file->folder_id,
        ]);

        return back();
    }

    public function destroy(File $file)
    {
        $this->authorize('delete', $file);

        $file->shares()->delete();
        $file->delete();

        return back();
    }
}
