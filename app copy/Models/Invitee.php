<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invitee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'user_id',
    ];

    protected static function booted()
    {
        parent::booted();

        static::creating(function ($invitee) {
            $user = User::query()->where('email', $invitee->email)->first();

            if ($user) {
                $invitee->email = $user->email;
                $invitee->name = $user->name;
                $invitee->user_id = $user->id;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function events()
    {
        return $this->belongsToMany(CalendarEvent::class)
            ->withPivot('invitation_status');
    }
}
