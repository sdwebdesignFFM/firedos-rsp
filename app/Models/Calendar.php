<?php

namespace App\Models;

use App\Models\Enums\CalendarType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function events()
    {
        return $this->hasMany(CalendarEvent::class);
    }
}
