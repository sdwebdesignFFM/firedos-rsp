<?php

namespace App\Models;

use App\Models\Enums\LocaleType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    use HasFactory;

    protected $fillable = [
        'translatable_id',
        'translatable_type',
        'locale',
        'field',
        'content',
    ];

    protected $casts = [
        'locale' => LocaleType::class,
    ];

    public function translatable()
    {
        return $this->morphTo();
    }

    public function scopeWithUsersLocale(Builder $query, User|null $user = null)
    {
        $user ??= auth()->user();

        return $query->where('locale', $user->locale);
    }
}
