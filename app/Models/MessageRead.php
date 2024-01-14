<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class MessageRead extends Pivot
{
    use HasFactory;
    use HasRelationships;

    protected $table = 'message_reads';

    protected $fillable = ['message_id', 'user_id', 'read_at', 'notified_at'];

    protected $casts = [
        'read_at' => 'datetime',
        'notified_at' => 'datetime',
    ];

    public function message()
    {
        return $this->belongsTo(Message::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function conversation()
    {
        return $this->hasOneDeepFromRelations($this->message(), (new Message())->conversation());
    }

    public function scopeUnread(Builder $query)
    {
        $query->whereNull('read_at');
    }

    public function scopeRead(Builder $query)
    {
        $query->whereNotNull('read_at');
    }

    public function scopeNotNotified(Builder $query)
    {
        $query->whereNull('notified_at');
    }

    public function scopeForUser($query, User $user)
    {
        $query->where('user_id', $user->id);
    }
}
