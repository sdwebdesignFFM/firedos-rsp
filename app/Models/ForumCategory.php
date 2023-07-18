<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ForumCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (ForumCategory $category) {
            $category->slug = Str::slug($category->title);
        });
    }

    public function threads()
    {
        return $this->hasMany(ForumThread::class);
    }
}
