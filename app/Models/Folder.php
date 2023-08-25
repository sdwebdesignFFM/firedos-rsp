<?php

namespace App\Models;

use App\Actions\GetAccessibleFolders;
use App\Models\Traits\Shareable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;
use Illuminate\Support\Str;

class Folder extends Model
{
    use HasFactory;
    use HasRecursiveRelationships;
    use Shareable;

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'owner_id',
    ];

    protected $appends = [
        'virtual_path',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Folder $folder) {
            throw_if(!$folder->parent_id && $folder->owner->getRootFolder(), new \Exception('Root folder already exists'));

            $folder->slug = Str::slug($folder->name);
        });

        static::updating(function (Folder $folder) {
            if (!$folder->parent_id && $folder->owner->getRootFolder()) {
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

    protected function virtualPath(): Attribute
    {
        return Attribute::make(
            get: function () {
                /** @var User $user */
                $user = auth()->user();
                if (!$user) {
                    return null;
                }

                $virtualPath = [];

                $ancestors = $this->ancestors()->get();
                $ancestors->each(function ($ancestor) use ($user, &$virtualPath) {
                    if ($user->canAccessFolder($ancestor)) {
                        $virtualPath[] = $ancestor->slug;
                    } else {
                        return false;
                    }
                });

                $virtualPath = implode('/', array_reverse($virtualPath));

                return empty($virtualPath) ? $this->slug : "{$virtualPath}/{$this->slug}";
            }
        );
    }
}
