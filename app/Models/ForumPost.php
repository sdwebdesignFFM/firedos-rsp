<?php

namespace App\Models;

use App\Models\Traits\Likeable;
use App\Observers\ForumPostObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[ObservedBy(ForumPostObserver::class)]
class ForumPost extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;
    use Likeable;
    use SoftDeletes;

    protected $fillable = [
        'body',
        'user_id',
        'parent_id',
        'forum_thread_id',
    ];

    public function thread()
    {
        return $this->belongsTo(ForumThread::class, 'forum_thread_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(ForumPost::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(ForumPost::class, 'parent_id');
    }

    protected function strippedBody(): Attribute
    {
        return Attribute::make(
            get: function () {
                return strip_tags($this->body);
            }
        );
    }

    protected function excerpt(): Attribute
    {
        return Attribute::make(
            get: function () {
                return substr($this->body, 0, 100);
            }
        );
    }
}
