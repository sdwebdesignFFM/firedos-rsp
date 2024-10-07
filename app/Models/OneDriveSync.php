<?php

namespace App\Models;

use App\Models\Enums\OneDriveSyncStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Laravel\Scout\Searchable;

class OneDriveSync extends Model
{
    /** @use HasFactory<\Database\Factories\OneDriveSyncFactory> */
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'folder_id',
        'path',
        'last_synced_at',
        'sync_status',
    ];

    protected $casts = [
        'last_synced_at' => 'datetime',
        'sync_status' => OneDriveSyncStatus::class,
    ];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    public function makeSearchableUsing(Collection $models): Collection
    {
        return $models->load('folder');
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'folder_name' => $this->folder?->name,
            'path' => $this->path,
            'sync_status' => $this->sync_status,
            'last_synced_at' => $this->last_synced_at,
        ];
    }

    public function scopeSearch(Builder $query, string $value): Builder
    {
        $ids = self::search($value)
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
