<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Scout\Searchable;

class Group extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['name'];

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function shares(): HasMany
    {
        return $this->hasMany(Share::class);
    }

    public function scopeSearch(Builder $query, string $search, bool $withTrashed = false)
    {
        $ids = self::search($search)
            ->when($withTrashed, fn ($query) => $query->withTrashed())
            ->get()
            ->pluck('id')
            ->toArray();

        $orders = array_map(function ($item) {
            return "id = {$item} desc";
        }, $ids);
        $rawOrder = implode(', ', $orders);

        return $query->whereIn('id', $ids)->orderByRaw($rawOrder);
    }
}
