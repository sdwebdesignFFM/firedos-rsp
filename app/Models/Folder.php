<?php

namespace App\Models;

use App\Actions\GenerateBreadcrumbs;
use App\Models\Traits\Shareable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

class Folder extends Model
{
    use HasFactory;
    use HasRecursiveRelationships;
    use HasUlids;
    use Searchable;
    use Shareable;

    protected $fillable = [
        'name',
        'onedrive_id',
        'slug',
        'parent_id',
        'owner_id',
        'is_shared_root',
    ];

    protected function casts(): array
    {
        return [
            'is_shared_root' => 'boolean',
        ];
    }

    protected $appends = [
        'breadcrumbs',
        'can_write_by_user',
        'can_delete_by_user',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Folder $folder) {
            if (
                ! $folder->parent_id &&
                ! $folder->is_shared_root &&
                $folder->owner->getRootFolder()
            ) {
                throw new \Exception('Root folder already exists');
            }

            $folder->slug = Str::slug($folder->name);
        });

        static::updating(function (Folder $folder) {
            if (! $folder->parent_id && $folder->owner->getRootFolder()) {
                return false;
            }

            // Prevent renaming or moving shared root folders
            if ($folder->is_shared_root && ($folder->isDirty('name') || $folder->isDirty('parent_id'))) {
                return false;
            }

            $folder->slug = Str::slug($folder->name);
        });
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }

    public function oneDriveSync(): HasOne
    {
        return $this->hasOne(OneDriveSync::class);
    }

    protected function breadcrumbs(): Attribute
    {
        return Attribute::make(
            get: function () {
                return GenerateBreadcrumbs::run($this);
            }
        );
    }

    public function canWriteByUser(): Attribute
    {
        return Attribute::make(
            get: fn () => auth()->user()?->can('update', $this) ?? false
        );
    }

    public function canDeleteByUser(): Attribute
    {
        return Attribute::make(
            get: fn () => auth()->user()?->can('delete', $this) ?? false
        );
    }

    public static function getSyncedOneDriveFolder(): Folder
    {
        return Folder::query()->where([
            'name' => 'Synced OneDrive',
            'parent_id' => null,
        ])->firstOrFail();
    }

    public function isOneDriveFolder(): bool
    {
        return ! is_null($this->onedrive_id);
    }

    public function isSharedRoot(): bool
    {
        return $this->is_shared_root;
    }

    public function isRootFolder(?User $user = null): bool
    {
        $user = $user ?? auth()->user();

        if (! $user) {
            return false;
        }

        return $this->parent_id === null &&
            ! $this->is_shared_root &&
            $this->owner_id === $user->id;
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'owner_id' => $this->owner_id,
            'parent_id' => $this->parent_id,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
