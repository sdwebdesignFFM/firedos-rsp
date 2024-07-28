<?php

namespace App\Models;

use App\Observers\MessageObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([MessageObserver::class])]
class Message extends Model
{
    use HasFactory;

    protected $fillable = ['body', 'sender_id'];

    protected $with = ['sender', 'messageReads'];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function messageReads()
    {
        return $this->hasMany(MessageRead::class);
    }

    public function setReadByUser(User $user)
    {
        $this->messageReads()->updateOrCreate(
            ['user_id' => $user->id],
            ['read_at' => now()],
        );
    }
}
