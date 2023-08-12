<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Enums\SharePermissionType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use App\Models\Enums\LocaleType;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Scout\Searchable;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRelationships;
    use Searchable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'locale',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'locale' => LocaleType::class
    ];

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
        ];
    }

    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function messageReads(): HasMany
    {
        return $this->hasMany(MessageRead::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(ForumPost::class);
    }

    public function threads(): HasMany
    {
        return $this->hasMany(ForumThread::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function invitee(): HasOne
    {
        return $this->hasOne(Invitee::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class);
    }

    public function ownedFolders(): HasMany
    {
        return $this->hasMany(Folder::class, 'owner_id');
    }

    public function ownedFiles(): HasMany
    {
        return $this->hasMany(File::class, 'owner_id');
    }

    public function shares(): HasMany
    {
        return $this->hasMany(Share::class, 'owner_id');
    }

    public function directlyAssignedShares(): HasMany
    {
        return $this->hasMany(Share::class, 'shared_with_id');
    }

    public function indirectlyAssignedShares()
    {
        return $this->hasManyDeepFromRelations($this->groups(), (new Group)->shares());
    }

    public function getAllAssignedShares(): Collection
    {
        return Share::where('shared_with_id', $this->id)
            ->orWhereHas('sharedWithGroup.users', function ($query) {
                $query->where('users.id', $this->id);
            })->get();
    }

    public function canAccessFolder(Folder $folder): bool
    {
        return $this->id === $folder->owner_id
            || $this->directlyAssignedShares->contains(
                fn ($share) =>
                $share->shareable_id === $folder->id && $share->shareable_type === 'folder'
            )
            || $this->indirectlyAssignedShares->contains(
                fn ($share) =>
                $share->shareable_id === $folder->id && $share->shareable_type === 'folder'
            );
    }

    public function canWriteFolder(Folder $folder): bool
    {
        return $this->id === $folder->owner_id
            || $this->directlyAssignedShares->contains(
                fn ($share) =>
                $share->shareable_id === $folder->id &&
                    $share->shareable_type === 'folder' &&
                    $share->permission === SharePermissionType::WRITE
            )
            || $this->indirectlyAssignedShares->contains(
                fn ($share) =>
                $share->shareable_id === $folder->id &&
                    $share->shareable_type === 'folder' &&
                    $share->permission === SharePermissionType::WRITE
            );
    }

    public function canDeleteFolder(Folder $folder): bool
    {
        return $this->id === $folder->owner_id
            || $this->directlyAssignedShares->contains(
                fn ($share) =>
                $share->shareable_id === $folder->id &&
                    $share->shareable_type === 'folder' &&
                    $share->permission === SharePermissionType::DELETE
            )
            || $this->indirectlyAssignedShares->contains(
                fn ($share) =>
                $share->shareable_id === $folder->id &&
                    $share->shareable_type === 'folder' &&
                    $share->permission === SharePermissionType::DELETE
            );
    }

    public function canWriteFile(File $file)
    {
        return $this->id === $file->owner_id
            || $this->directlyAssignedShares->contains(
                fn ($share) =>
                $share->shareable_id === $file->id &&
                    $share->shareable_type === 'file' &&
                    $share->permission === SharePermissionType::WRITE
            )
            || $this->indirectlyAssignedShares->contains(
                fn ($share) =>
                $share->shareable_id === $file->id &&
                    $share->permission === SharePermissionType::WRITE
            );
    }

    public function canDeleteFile(File $file)
    {
        return $this->id === $file->owner_id
            || $this->directlyAssignedShares->contains(
                fn ($share) =>
                $share->shareable_id === $file->id &&
                    $share->shareable_type === 'file' &&
                    $share->permission === SharePermissionType::DELETE
            )
            || $this->indirectlyAssignedShares->contains(
                fn ($share) =>
                $share->shareable_id === $file->id &&
                    $share->shareable_type === 'file' &&
                    $share->permission === SharePermissionType::DELETE
            );
    }
}
