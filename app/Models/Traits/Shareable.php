<?php

namespace App\Models\Traits;

use App\Actions\ApplyInheritedShares;
use App\Models\Enums\SharePermissionType;
use App\Models\Share;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

trait Shareable
{
    protected static function bootShareable()
    {
        static::created(function ($model) {
            ApplyInheritedShares::run($model);
        });

        static::deleting(function ($model) {
            $model->shares()->delete();
        });
    }

    public function shares(): MorphMany
    {
        return $this->morphMany(Share::class, 'shareable');
    }

    /**
     * Share the folder with the given users and/or groups.
     */
    public function share(array $users = [], array $groups = [], string $permission): Collection
    {
        if (SharePermissionType::from($permission) === null) {
            throw new \InvalidArgumentException('Invalid permission type.');
        }

        $shares = collect();

        foreach ($users as $user) {
            $shares->push($this->shares()->firstOrCreate([
                'owner_id' => $this->owner_id,
                'shared_with_id' => $user['id'],
                'permission' => $permission,
            ]));
        }

        foreach ($groups as $group) {
            $shares->push($this->shares()->firstOrCreate([
                'owner_id' => $this->owner_id,
                'group_id' => $group['id'],
                'permission' => $permission,
            ]));
        }

        return $shares;
    }
}
