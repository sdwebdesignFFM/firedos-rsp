<?php

namespace App\Models;

use App\Models\Enums\SharePermissionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Share extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_id',
        'folder_id',
        'owner_id',
        'group_id',
        'shared_with_id',
        'external_user_id',
        'permission',
        'token',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'permission' => SharePermissionType::class,
    ];

    protected $hidden = ['token'];

    protected $with = ['file', 'folder', 'sharedWithGroup', 'sharedWithUser', 'sharedWithExternalUser'];

    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sharedWithGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function sharedWithUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shared_with_id');
    }

    public function sharedWithExternalUser(): BelongsTo
    {
        return $this->belongsTo(ExternalUser::class, 'external_user_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }
}
