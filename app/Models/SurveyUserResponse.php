<?php

namespace App\Models;

use App\Models\Enums\SurveyResponseStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyUserResponse extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => SurveyResponseStatus::class,
            'remind_at' => 'datetime',
            'completed_at' => 'datetime',
            'display_count' => 'integer',
        ];
    }

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', SurveyResponseStatus::Pending);
    }

    public function scopeParticipated(Builder $query): Builder
    {
        return $query->where('status', SurveyResponseStatus::Participated);
    }

    public function scopeDeclined(Builder $query): Builder
    {
        return $query->where('status', SurveyResponseStatus::Declined);
    }

    public function scopeRemindLater(Builder $query): Builder
    {
        return $query->where('status', SurveyResponseStatus::RemindLater);
    }

    public function scopeReadyForReminder(Builder $query): Builder
    {
        return $query->where('status', SurveyResponseStatus::RemindLater)
            ->where('remind_at', '<=', now());
    }

    public function shouldShowPopup(int $maxDisplays): bool
    {
        if ($this->status === SurveyResponseStatus::Participated) {
            return false;
        }

        if ($this->status === SurveyResponseStatus::Declined) {
            return false;
        }

        if ($this->display_count >= $maxDisplays) {
            return false;
        }

        if ($this->status === SurveyResponseStatus::RemindLater && $this->remind_at > now()) {
            return false;
        }

        return true;
    }

    public function markAsParticipated(): void
    {
        $this->update([
            'status' => SurveyResponseStatus::Participated,
            'completed_at' => now(),
        ]);
    }

    public function markAsDeclined(): void
    {
        $this->update([
            'status' => SurveyResponseStatus::Declined,
        ]);
    }

    public function markAsRemindLater(): void
    {
        $this->update([
            'status' => SurveyResponseStatus::RemindLater,
            'remind_at' => now()->addHour(),
            'display_count' => $this->display_count + 1,
        ]);
    }

    public function incrementDisplayCount(): void
    {
        $this->increment('display_count');
    }
}
