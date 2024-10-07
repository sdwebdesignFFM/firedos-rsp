<?php

namespace App\Models;

use App\Events\FileDeletedEvent;
use App\Models\Traits\Shareable;
use App\Models\Traits\Taggable;
use Illuminate\Database\Eloquent\Casts\Attribute;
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
        'onedrive_id',
        'owner_id',
        'name',
        'path',
        'mime_type',
        'size',
        'extension',
    ];

    protected $with = ['tags'];

    protected $appends = ['signed_url', 'can_write_by_user', 'can_delete_by_user'];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($file) {
            Storage::delete($file->path);
            event(new FileDeletedEvent($file));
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

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function canWriteByUser(): Attribute
    {
        return Attribute::make(
            get: fn() => auth()->user()?->canWriteFile($this) ?? false
        );
    }

    public function canDeleteByUser(): Attribute
    {
        return Attribute::make(
            get: fn() => auth()->user()?->canDeleteFile($this) ?? false
        );
    }

    protected function signedUrl(): Attribute
    {
        $expirationDuration = now()->addMinutes(1);

        return Attribute::make(
            get: fn() => Storage::temporaryUrl(
                $this->path,
                $expirationDuration
            )
        );
    }

    public function isOneDriveFile(): bool
    {
        return !is_null($this->onedrive_id);
    }

    public function getUrl()
    {
        //
    }
}
