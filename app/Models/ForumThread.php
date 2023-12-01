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
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class ForumThread extends Model
{
    use HasFactory;
    use SoftDeletes;
    use HasRelationships;

    protected $fillable = [
        'title',
        'body',
        'forum_category_id',
        'is_solved_at',
    ];

    protected $casts = [
        'is_solved_at' => 'datetime',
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

    protected function strippedBody(): Attribute
    {
        return Attribute::make(
            get: function () {
                return strip_tags($this->body);
            }
        );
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
}
