<?php

namespace App\Models\Traits;

use App\Models\Share;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

trait Shareable
{
    public function shares(): MorphMany
    {
        return $this->morphMany(Share::class, 'shareable');
    }

    /**
     * Share the folder with the given users and/or groups.
     */
    public function share(array $users = [], array $groups = []): Collection
    {
        $shares = collect();

        foreach ($users as $user) {
            $shares->push($this->shares()->firstOrCreate([
                'owner_id' => $this->owner_id,
                'shared_with_id' => $user['id'],
                'permission' => $user['permission'],
            ]));
        }

        foreach ($groups as $group) {
            $shares->push($this->shares()->firstOrCreate([
                'owner_id' => $this->owner_id,
                'group_id' => $group['id'],
                'permission' => $group['permission'],
            ]));
        }

        return $shares;
    }
}
