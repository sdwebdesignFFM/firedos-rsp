<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Enums\ConversationStatus;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'status',
        'subject',
    ];

    protected $casts = [
        'status' => ConversationStatus::class,
    ];

    public function participants()
    {
        return $this->belongsToMany(User::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function messageReads()
    {
        return $this->hasManyThrough(MessageRead::class, Message::class);
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function scopeWithParticipants(Builder $query)
    {
        $query->with(['participants' => function ($query) {
            $query->whereNot('user_id', auth()->id());
        }]);
    }

    public function scopeWithExactParticipants(Builder $query, array $ids)
    {
        $allIds = [...$ids, auth()->id()];

        $query->whereHas('participants', function ($query) use ($allIds) {
            $query->whereIn('users.id', $allIds);
        }, '=', count($allIds))
            ->whereDoesntHave('participants', function ($query) use ($allIds) {
                $query->whereNotIn('users.id', $allIds);
            });
    }

    public function scopeWithLatestMessage(Builder $query)
    {
        $query->with(['latestMessage' => function ($query) {
            $query->with(['sender' => function ($query) {
                $query->select('id', 'name');
            }]);
        }]);
    }
}
