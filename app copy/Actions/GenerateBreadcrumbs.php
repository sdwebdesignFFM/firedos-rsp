<?php

namespace App\Actions;

use App\Models\Folder;
use Lorisleiva\Actions\Concerns\AsAction;

class GenerateBreadcrumbs
{
    use AsAction;

    private $breadcrumbs = [];

    public function handle(Folder $folder): array | null
    {
        $this->addCurrentFolderToBreadcrumbs($folder);
        $this->getAccessibleFolders($folder);
        $this->removeRootFromBreadcrumbs();

        $this->orderBreadcrumbs();

        return $this->breadcrumbs;
    }

    private function getAccessibleFolders(Folder $folder)
    {
        /** @var User $user */
        $user = auth()->user();
        if (!$user) return null;

        $ancestors = $folder->ancestors()->get();

        $ancestors->each(function ($ancestor) use ($user) {
            if ($user->canAccessFolder($ancestor)) {
                $this->breadcrumbs[] = [
                    'id' => $ancestor->id,
                    'name' => $ancestor->name,
                    'slug' => $ancestor->slug,
                ];
            } else {
                return false;
            }
        });
    }

    private function addCurrentFolderToBreadcrumbs(Folder $folder)
    {
        $this->breadcrumbs[] = [
            'id' => $folder->id,
            'name' => $folder->name,
            'slug' => $folder->slug,
        ];
    }

    private function removeRootFromBreadcrumbs()
    {
        $rootFolderId = auth()->user()->getRootFolder()->id;

        if (count($this->breadcrumbs) === 0) {
            return;
        }

        if (end($this->breadcrumbs)['id'] === $rootFolderId) {
            array_pop($this->breadcrumbs);
        }
    }

    private function orderBreadcrumbs()
    {
        $this->breadcrumbs = array_reverse($this->breadcrumbs);
    }
}
