<?php

namespace App\Models;

use App\Models\Enums\InvitationStatus;
use App\Notifications\SendInvitationAcceptedNotification;
use App\Notifications\SendInvitationDeclinedNotification;
use App\Notifications\SendInvitationStatusChangedNotification;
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

    public function changeToAccepted()
    {
        $previousStatus = $this->invitation_status;
        $this->update(['invitation_status' => InvitationStatus::ACCEPTED]);
        $this->event->creator->notify(new SendInvitationStatusChangedNotification($this, $previousStatus));
    }

    public function changeToDeclined()
    {
        $previousStatus = $this->invitation_status;
        $this->update(['invitation_status' => InvitationStatus::DECLINED]);
        $this->event->creator->notify(new SendInvitationStatusChangedNotification($this, $previousStatus));
    }
}
