<?php

namespace App\Models;

use App\Events\ConversationUpdated;
use App\Events\MessageSent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['body', 'sender_id', 'read_at'];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($message) {
            $message->conversation->touch();

            broadcast(new MessageSent($message->conversation_id, $message->id))->toOthers();

            broadcast(new ConversationUpdated(
                conversationId: $message->conversation_id,
                participantIds: $message->conversation->participants->pluck('id')->toArray(),
            ));
        });

        static::updated(function ($message) {
            broadcast(new ConversationUpdated(
                conversationId: $message->conversation_id,
                participantIds: $message->conversation->participants->pluck('id')->toArray(),
            ));
        });
    }

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function setRead()
    {
        if ($this->sender_id !== auth()->id()) {
            $this->update(['read_at' => now()]);
        }
    }
}
