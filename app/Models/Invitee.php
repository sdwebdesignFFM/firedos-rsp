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
            if ($invitee->user_id) {
                $user = User::find($invitee->user_id);
                $invitee->email = $user->email;
                $invitee->name = $user->name;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
