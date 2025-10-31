<?php

namespace App\Actions;

use App\Models\Folder;
use App\Models\User;
use Lorisleiva\Actions\Concerns\AsAction;

class GenerateBreadcrumbs
{
    use AsAction;

    private $breadcrumbs = [];

    public function handle(Folder $folder): ?array
    {
        $user = auth()->user();
        if (! $user) {
            return null;
        }

        $this->addCurrentFolderToBreadcrumbs($folder);
        $this->getAccessibleFolders($folder, $user);
        $this->removeRootFromBreadcrumbs($user);

        $this->orderBreadcrumbs();

        return $this->breadcrumbs;
    }

    private function getAccessibleFolders(Folder $folder, User $user)
    {
        $ancestors = $folder->ancestors()->get();

        $ancestors->each(function ($ancestor) use ($user) {
            if ($user->can('view', $ancestor)) {
                $this->breadcrumbs[] = [
                    'id' => $ancestor->id,
                    'name' => $ancestor->name,
                    'slug' => $ancestor->slug,
                ];
            } else {
                $sharedFolder = $user->getSharedFolder();
                if ($sharedFolder) {
                    $this->breadcrumbs[] = [
                        'id' => $sharedFolder->id,
                        'name' => $sharedFolder->name,
                        'slug' => $sharedFolder->slug,
                    ];
                }

                return false; // Stop iteration after adding shared folder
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

    private function removeRootFromBreadcrumbs(User $user)
    {
        $rootFolder = $user->getRootFolder();

        // If user doesn't have a root folder, nothing to remove
        if (! $rootFolder) {
            return;
        }

        $rootFolderId = $rootFolder->id;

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
