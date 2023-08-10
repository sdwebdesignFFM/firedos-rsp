<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class Tag extends Model
{
    use HasFactory;
    use Prunable;

    protected $fillable = ['name'];

    public function prunable(): Builder
    {
        return static::query()->whereDoesntHave('taggables');
    }

    public function taggables()
    {
        return $this->hasMany(Taggable::class);
    }

    public function files()
    {
        return $this->morphedByMany(File::class, 'taggable');
    }
}
