<?php

namespace App\Models;

use App\Models\Enums\LocaleType;
use App\Models\Enums\StickyNoteType;
use App\Models\Traits\Commentable;
use App\Models\Traits\Likeable;
use App\Models\Traits\Translatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class StickyNote extends Model implements HasMedia
{
    use Commentable;
    use HasFactory;
    use InteractsWithMedia;
    use Likeable;
    use Searchable;
    use Translatable;

    protected $guarded = [];

    protected $appends = [
        'image_url',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'is_pinned' => 'boolean',
        'type' => StickyNoteType::class,
        'locale' => LocaleType::class,
    ];

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,
        ];
    }

    protected $translatableFields = ['title', 'body'];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(StickyNote::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(StickyNote::class, 'parent_id');
    }

    public function setPrivate()
    {
        $this->is_public = false;
        $this->save();
    }

    public function setPublic()
    {
        $this->is_public = true;
        $this->save();
    }

    public function pin()
    {
        $this->withoutEvents(function () {
            $this->update(['is_pinned' => true]);
        });
    }

    public function unpin()
    {
        $this->withoutEvents(function () {
            $this->update(['is_pinned' => false]);
        });
    }

    public function imageUrl(): Attribute
    {
        return Attribute::make(get: fn () => $this->getFirstMediaUrl());
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->useDisk('do_public')
            ->singleFile();
    }

    public function scopeNews(Builder $query)
    {
        $query->where('type', StickyNoteType::NEWS);
    }

    public function scopeNotes(Builder $query)
    {
        $query->where('type', StickyNoteType::NOTE);
    }

    public function scopePinned(Builder $query)
    {
        $query->where('is_pinned', true);
    }

    public function scopeUnpinned(Builder $query)
    {
        $query->where('is_pinned', false);
    }

    public function scopePinnedFirst(Builder $query)
    {
        $query->orderByDesc('is_pinned');
    }

    public function scopeSearch(Builder $query, string $searchString)
    {
        $ids = self::search($searchString)
            // ->when($withTrashed, fn ($query) => $query->withTrashed())
            ->get()
            ->pluck('id')
            ->toArray();

        $orders = array_map(function ($item) {
            return "id = {$item} desc";
        }, $ids);
        $rawOrder = implode(', ', $orders);

        return $query->whereIn('id', $ids)->orderByRaw($rawOrder);
    }

    public function scopeVisibleTo(Builder $query, User $user)
    {
        if ($user->hasPermissionTo('publish sticky notes')) {
            return $query;
        }

        $query->where(function ($q) use ($user) {
            $q->where('is_public', true)
                ->orWhere('user_id', $user->id);
        });
    }
}
