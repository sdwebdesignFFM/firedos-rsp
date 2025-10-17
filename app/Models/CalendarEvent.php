<?php

namespace App\Models;

use App\Mail\EventChangesMail;
use App\Mail\EventInvitation;
use App\Models\Enums\CalendarEventApprovalStatus;
use App\Models\Enums\CalendarEventType;
use App\Models\Enums\InviteeStatus;
use App\Models\Scopes\CalendarEventVisibilityScope;
use App\Observers\CalendarEventObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

#[ObservedBy(CalendarEventObserver::class)]
#[ScopedBy([CalendarEventVisibilityScope::class])]
class CalendarEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'calendar_id',
        'user_id',
        'title',
        'description',
        'type',
        'starts_at',
        'ends_at',
        'location',
        'link',
        'reminder_time_in_minutes',
        'approval_status',
        'is_full_day',
        'timezone',
    ];

    protected $casts = [
        'type' => CalendarEventType::class,
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_full_day' => 'boolean',
        'approval_status' => CalendarEventApprovalStatus::class,
    ];

    public function calendar()
    {
        return $this->belongsTo(Calendar::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function invitees()
    {
        return $this->belongsToMany(Invitee::class)
            ->withPivot('invitation_status');
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }

    protected function startsAt(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                // Display in user's timezone
                $displayTimezone = auth()->user()?->timezone ?? 'UTC';

                return Carbon::parse($value)->timezone($displayTimezone);
            },
        );
    }

    protected function endsAt(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                // Display in user's timezone
                $displayTimezone = auth()->user()?->timezone ?? 'UTC';

                return Carbon::parse($value)->timezone($displayTimezone);
            },
        );
    }

    /**
     * Get the event's start time in its original timezone
     */
    public function getStartsAtInEventTimezone(): Carbon
    {
        $eventTimezone = $this->timezone ?? auth()->user()?->timezone ?? 'UTC';

        return Carbon::parse($this->getRawOriginal('starts_at'))->timezone($eventTimezone);
    }

    /**
     * Get the event's end time in its original timezone
     */
    public function getEndsAtInEventTimezone(): Carbon
    {
        $eventTimezone = $this->timezone ?? auth()->user()?->timezone ?? 'UTC';

        return Carbon::parse($this->getRawOriginal('ends_at'))->timezone($eventTimezone);
    }

    public function scopeUpcoming(Builder $query)
    {
        return $query->where('starts_at', '>=', now());
    }

    public function scopePast(Builder $query)
    {
        return $query->where('starts_at', '<', now());
    }

    public function scopeForUser(Builder $query, User $user)
    {
        return $query->where('user_id', $user->id);
    }

    public function scopeBetween(Builder $query, string $start, string $end)
    {
        return $query->whereBetween('starts_at', [$start, $end]);
    }

    public function invite(string $email): void
    {
        $invitee = Invitee::firstOrCreate(['email' => $email]);

        $this->invitees()->attach(
            $invitee,
            ['invitation_status' => InviteeStatus::Pending]
        );

        $invitation = $this->invitations()
            ->where('invitee_id', $invitee->id)
            ->first();

        Mail::to($email)->queue(new EventInvitation($this, $invitation));
    }

    public function informAboutChanges(string $email): void
    {
        $invitation = $this->invitations()
            ->whereHas('invitee', fn ($query) => $query->where('email', $email))
            ->first();

        Mail::to($email)->queue(new EventChangesMail($this, $invitation));
    }

    /**
     * Approve the event after it has been created.
     */
    public function approve(): void
    {
        $this->update(['approval_status' => CalendarEventApprovalStatus::APPROVED]);
    }

    /**
     * Reject the event after it has been created.
     */
    public function reject(): void
    {
        $this->update(['approval_status' => CalendarEventApprovalStatus::REJECTED]);
    }
}
