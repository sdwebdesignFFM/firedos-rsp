<?php

namespace App\Models;

use App\Models\Enums\InvitationStatus;
use App\Notifications\SendInvitationAcceptedNotification;
use App\Notifications\SendInvitationDeclinedNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Invitation extends Pivot
{
    use HasFactory;

    protected $table = 'calendar_event_invitee';

    public $timestamps = true;

    public $incrementing = true;

    protected $fillable = [
        'invitation_status',
    ];

    protected $casts = [
        'invitation_status' => InvitationStatus::class,
    ];

    public function invitee()
    {
        return $this->belongsTo(Invitee::class);
    }

    public function event()
    {
        return $this->belongsTo(CalendarEvent::class, 'calendar_event_id');
    }

    public function accept()
    {
        $this->update(['invitation_status' => InvitationStatus::ACCEPTED]);
        $this->event->creator->notify(new SendInvitationAcceptedNotification($this));
    }

    public function decline()
    {
        $this->update(['invitation_status' => InvitationStatus::DECLINED]);
        $this->event->creator->notify(new SendInvitationDeclinedNotification($this));
    }
}
