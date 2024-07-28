<?php

namespace App\Actions;

use App\Models\Folder;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteFoldersRecursively
{
    use AsAction;

    public function handle(Folder $folder)
    {
        DB::transaction(function () use ($folder) {
            $folder->descendants()->each(function ($descendant) {
                $this->deleteFilesFrom($descendant);
                $descendant->delete();
            });

            $this->deleteFilesFrom($folder);
            $folder->delete();
        });
    }

    private function deleteFilesFrom(Folder $folder)
    {
        $folder->files()->each(function ($file) {
            $file->delete();
        });
    }
}
