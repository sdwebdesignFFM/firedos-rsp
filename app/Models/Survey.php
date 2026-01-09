<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Survey extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
            'max_displays' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function targets(): HasMany
    {
        return $this->hasMany(SurveyTarget::class);
    }

    public function userResponses(): HasMany
    {
        return $this->hasMany(SurveyUserResponse::class);
    }

    public function targetUsers(): MorphToMany
    {
        return $this->morphedByMany(User::class, 'targetable', 'survey_targets');
    }

    public function targetGroups(): MorphToMany
    {
        return $this->morphedByMany(Group::class, 'targetable', 'survey_targets');
    }

    public function targetOrganizations(): MorphToMany
    {
        return $this->morphedByMany(Organization::class, 'targetable', 'survey_targets');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now());
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->where('is_active', false)
                ->orWhere('starts_at', '>', now())
                ->orWhere('ends_at', '<', now());
        });
    }

    public function isActive(): bool
    {
        return $this->is_active
            && $this->starts_at <= now()
            && $this->ends_at >= now();
    }
}
