<?php

namespace App\Actions;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Support\Collection;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateOrUpdateShares
{
    use AsAction;

    public function handle(Folder | File $shareable, array $users, array $groups): Collection
    {
        $shares = collect();

        foreach ($users as $user) {
            $shares->push($shareable->shares()->updateOrCreate(
                [
                    'owner_id' => $shareable->owner_id,
                    'shared_with_id' => $user['id'],

                ],
                [
                    'permission' => $user['permission']
                ]
            ));
        }

        foreach ($groups as $group) {
            $shares->push($shareable->shares()->updateOrCreate(
                [
                    'owner_id' => $shareable->owner_id,
                    'group_id' => $group['id'],

                ],
                [
                    'permission' => $group['permission']
                ]
            ));
        }

        $this->removeUnassignedShares($shareable, $shares);

        return $shares;
    }

    private function removeUnassignedShares(Folder | File $shareable, Collection $shares): void
    {
        $shareable->shares()
            ->whereNotIn('id', $shares->pluck('id'))
            ->delete();
    }
}
