<?php

namespace App\Actions;

use App\Models\TemporaryMedia;
use Lorisleiva\Actions\Concerns\AsAction;
use Spatie\MediaLibrary\HasMedia;

class ConvertTemporaryMedia
{
    use AsAction;

    public function handle(HasMedia $model, string $collectionName, ?string $draftId = null)
    {
        if (! $draftId) {
            return;
        }

        TemporaryMedia::query()
            ->with('media')->where('draft_id', $draftId)->get()
            ->each(function ($temp) use ($model, $collectionName) {
                $temp->media->each->move($model, $collectionName, 'do_public');
            });
    }
}
