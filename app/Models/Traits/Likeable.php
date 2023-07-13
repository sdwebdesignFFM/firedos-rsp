<?php

namespace App\Models\Traits;

use App\Models\Like;
use App\Models\User;

trait Likeable
{
    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function like(User $user = null)
    {
        $this->likes()->firstOrCreate([
            'user_id' => $user ? $user->id : auth()->id(),
        ]);
    }

    public function unlike(User $user = null)
    {
        $this->likes()
            ->where('user_id', $user ? $user->id : auth()->id())
            ->delete();
    }

    public function isLikedBy(User $user = null): bool
    {
        return $this->likes()
            ->where('user_id', $user ? $user->id : auth()->id())
            ->exists();
    }
}
