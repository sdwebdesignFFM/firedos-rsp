<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class ForumThread extends Model implements HasMedia
{
    use HasFactory;
    use SoftDeletes;
    use HasRelationships;
    use InteractsWithMedia;

    protected $fillable = [
        'title',
        'body',
        'forum_category_id',
        'is_solved_at',
        'pinned_at',
        'solution_id',
        'published_at',
        'latest_posted_at'
    ];

    protected $casts = [
        'is_solved_at' => 'datetime',
        'pinned_at' => 'datetime',
        'published_at' => 'datetime',
        'latest_posted_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ForumCategory::class, 'forum_category_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(ForumPost::class);
    }

    public function latestPost(): HasOne
    {
        return $this->hasOne(ForumPost::class)->latestOfMany();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'forum_thread_followers');
    }

    public function likes()
    {
        return $this->hasManyDeepFromRelations(
            $this->posts(),
            (new ForumPost())->likes()
        );
    }

    public function solution()
    {
        return $this->belongsTo(ForumPost::class, 'solution_id');
    }

    protected function strippedBody(): Attribute
    {
        return Attribute::make(
            get: function () {
                return strip_tags($this->body);
            }
        );
    }

    public function pin()
    {
        $this->update(['pinned_at' => now()]);
    }

    public function unpin()
    {
        $this->update(['pinned_at' => null]);
    }

    public function scopeSelfCreated(Builder $query)
    {
        return $query->where('user_id', auth()->id());
    }

    public function scopeSearch(Builder $query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
            ->orWhere('body', 'like', "%{$search}%");
    }

    public function scopePopularAllTime(Builder $query)
    {
        return $query->orderBy('view_count', 'desc');
    }

    public function scopeMostLiked(Builder $query)
    {
        return $query->withCount('likes')->orderBy('likes_count', 'desc');
    }

    public function scopeNoReplies(Builder $query)
    {
        return $query->doesntHave('posts');
    }

    public function scopeParticipating(Builder $query)
    {
        $query->whereHas('posts', function ($query) {
            $query->where('user_id', auth()->id());
        });
    }

    public function scopeSolved(Builder $query)
    {
        $query->whereNotNull('solution_id');
    }

    public function scopeUnsolved(Builder $query)
    {
        $query->whereNull('solution_id');
    }

    public function scopePublished(Builder $query)
    {
        if (auth()->user()->hasPermissionTo('publish threads')) {
            return $query;
        }

        return $query->whereNotNull('published_at')
            ->orWhere('user_id', auth()->id());
    }

    public function scopeUnpublished(Builder $query)
    {
        if (auth()->user()->hasPermissionTo('publish threads')) {
            return $query->whereNull('published_at');
        }

        return $query->whereNull('published_at')
            ->whereBelongsTo(auth()->user());
    }

    public function scopeOrderByLatestPost(Builder $query)
    {
        $query->latest('latest_posted_at');
    }

    public function publish()
    {
        $this->update([
            'published_at' => now(),
        ]);
    }

    public function unpublish()
    {
        $this->update([
            'published_at' => null,
        ]);
    }
}
