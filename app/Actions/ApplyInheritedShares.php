<?php

namespace App\Actions;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Database\Eloquent\Model;
use Lorisleiva\Actions\Concerns\AsAction;

class ApplyInheritedShares
{
    use AsAction;

    public function handle(File|Folder $item)
    {
        $parent = $this->getParent($item);

        if (! $parent) {
            return;
        }

        $parentShares = $parent->shares;

        foreach ($parentShares as $parentShare) {
            $item->shares()->updateOrCreate(
                [
                    'owner_id' => $parentShare->owner_id,
                    'shared_with_id' => $parentShare->shared_with_id,
                    'external_user_id' => $parentShare->external_user_id,
                    'group_id' => $parentShare->group_id,
                ],
                [
                    'permission' => $parentShare->permission,
                ]
            );
        }

        // If it's a folder, apply shares to all its contents
        if ($item instanceof Folder) {
            $this->applyToFolderContents($item);
        }
    }

    private function getParent(Model $item): ?Model
    {
        if ($item instanceof File) {
            return $item->folder;
        }

        if ($item instanceof Folder) {
            return $item->parent;
        }

        return null;
    }

    private function applyToFolderContents(Folder $folder)
    {
        $folder->files->each(fn ($file) => $this->handle($file));
        $folder->children->each(fn ($subfolder) => $this->handle($subfolder));
    }
}
