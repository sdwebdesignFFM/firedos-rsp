<?php

namespace App\Models;

use App\Models\Traits\Shareable;
use App\Models\Traits\Taggable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class File extends Model
{
    use HasFactory;
    use HasUlids;
    use Taggable;
    use Shareable;

    protected $fillable = [
        'folder_id',
        'owner_id',
        'name',
        'path',
        'mime_type',
        'size',
        'extension',
    ];

    protected $with = ['tags'];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($file) {
            Storage::delete($file->path);
        });
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
