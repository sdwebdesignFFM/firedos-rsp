<?php

namespace App\Models;

use App\Models\Enums\CalendarEventType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalendarEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'calendar_id',
        'user_id',
        'title',
        'description',
        'type',
        'starts_at',
        'ends_at',
        'location',
        'link',
        'reminder_time_in_minutes',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'type' => CalendarEventType::class,
    ];

    public function calendar()
    {
        return $this->belongsTo(Calendar::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function invitees()
    {
        return $this->belongsToMany(Invitee::class)->withPivot('invitation_status');
    }

    public function scopeUpcoming(Builder $query)
    {
        return $query->where('starts_at', '>=', now());
    }

    public function scopePast(Builder $query)
    {
        return $query->where('starts_at', '<', now());
    }

    public function scopeForUser(Builder $query, User $user)
    {
        return $query->where('user_id', $user->id);
    }
}
