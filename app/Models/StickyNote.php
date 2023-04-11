<?php

namespace App\Models;

use App\Models\Traits\Commentable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class StickyNote extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;
    use Commentable;

    protected $guarded = [];

    protected $casts = [
        'is_public' => 'boolean',
        'is_pinned' => 'boolean',
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(StickyNote::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(StickyNote::class, 'parent_id');
    }

    public function setPrivate()
    {
        $this->is_public = false;
        $this->save();
    }

    public function setPublic()
    {
        $this->is_public = true;
        $this->save();
    }

    public function pin()
    {
        $this->is_pinned = true;
        $this->save();
    }
}
