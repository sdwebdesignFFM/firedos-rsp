<?php

namespace App\Models;

use App\Models\Enums\CalendarType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Calendar extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'type',
    ];

    protected $casts = [
        'type' => CalendarType::class,
    ];

    protected $appends = [
        'is_public',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(CalendarEvent::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class);
    }

    public function getIsPublicAttribute(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->groups->count() === 0,
        );
    }

    public function isPublic(): bool
    {
        return $this->groups->count() === 0;
    }

    public function scopeAccessibleCalendars(Builder $query)
    {
        $query->whereDoesntHave('groups')
            ->orWhereHas('groups', function ($query) {
                $query->whereHas('users', function ($query) {
                    $query->where('user_id', auth()->id());
                });
            });
    }
}
