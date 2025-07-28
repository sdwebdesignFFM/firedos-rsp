<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Enums\SharePermissionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use App\Models\Enums\LocaleType;
use App\Models\Enums\OrderStatus;
use App\Models\Traits\HasFolder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Scout\Searchable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class User extends Authenticatable implements HasMedia
{
    use HasApiTokens, HasFactory, Notifiable, HasRelationships;
    use Searchable;
    use HasFolder;
    use HasRoles;
    use InteractsWithMedia;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'organization_id',
        'name',
        'email',
        'password',
        'locale',
        'timezone',
        'password_changed_at',
        'last_login_at',
        'gdpr_accepted_at',
        'last_activity_at',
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

    protected $with = ['media'];

    protected $appends = ['avatar'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'locale' => LocaleType::class,
        'password_changed_at' => 'datetime',
        'last_login_at' => 'datetime',
        'gdpr_accepted_at' => 'datetime',
        'last_activity_at' => 'datetime',
    ];

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
        ];
    }

    public function avatar(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->getFirstMediaUrl('avatar') ?: null,
        );
    }

    public function creditBalance(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->organization->organizationBudgetForCurrentYear->budget_amount,
        );
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function userSettings(): HasMany
    {
        return $this->hasMany(UserSetting::class);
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

    public function followedThreads(): BelongsToMany
    {
        return $this->belongsToMany(ForumThread::class, 'forum_thread_followers');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function activeOrder()
    {
        return $this->hasOne(Order::class)
            ->where('status', OrderStatus::DRAFT);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')
            ->singleFile()
            ->useDisk('do_public')
            ->registerMediaConversions(function (Media $media = null) {
                $this->addMediaConversion('thumb')
                    ->width(100)
                    ->height(100);
            });
    }

    public function hasPendingInvitation(): bool
    {
        return is_null($this->password_changed_at);
    }

    public function scopeSearch(Builder $query, string $search, bool $withTrashed = false)
    {
        $ids = self::search($search)
            ->when($withTrashed, fn($query) => $query->withTrashed())
            ->get()
            ->pluck('id')
            ->toArray();

        $orders = array_map(function ($item) {
            return "id = {$item} desc";
        }, $ids);
        $rawOrder = implode(', ', $orders);

        return $query->whereIn('id', $ids)->orderByRaw($rawOrder);
    }


    public function scopeWithUsedStorageVolume(Builder $query)
    {
        $query->addSelect([
            'used_storage_volume' => File::selectRaw('sum(size)')
                ->whereColumn('owner_id', 'users.id')
        ]);
    }

    public function getAllAssignedShares(): Collection
    {
        return Share::where('shared_with_id', $this->id)
            ->orWhereHas('sharedWithGroup.users', function ($query) {
                $query->where('users.id', $this->id);
            })->get();
    }

    public function canViewFile(File $file)
    {
        return $this->id === $file->owner_id
            || $this->directlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $file->id &&
                    $share->shareable_type === 'file'
            )
            || $this->indirectlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $file->id &&
                    $share->shareable_type === 'file'
            );
    }

    public function canWriteFile(File $file)
    {
        return $this->id === $file->owner_id
            || $this->directlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $file->id &&
                    $share->shareable_type === 'file' &&
                    ($share->permission === SharePermissionType::WRITE ||
                        $share->permission === SharePermissionType::DELETE)
            )
            || $this->indirectlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $file->id &&
                    $share->shareable_type === 'file' &&
                    ($share->permission === SharePermissionType::WRITE ||
                        $share->permission === SharePermissionType::DELETE)
            );
    }

    public function canDeleteFile(File $file)
    {
        return $this->id === $file->owner_id
            || $this->directlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $file->id &&
                    $share->shareable_type === 'file' &&
                    $share->permission === SharePermissionType::DELETE
            )
            || $this->indirectlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $file->id &&
                    $share->shareable_type === 'file' &&
                    $share->permission === SharePermissionType::DELETE
            );
    }

    public function follow(ForumThread $thread): void
    {
        $this->followedThreads()->syncWithoutDetaching($thread);
    }

    public function unfollow(ForumThread $thread): void
    {
        $this->followedThreads()->detach($thread);
    }
}
