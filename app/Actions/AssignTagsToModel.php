<?php

namespace App\Actions;

use App\Models\Tag;
use Lorisleiva\Actions\Concerns\AsAction;

class AssignTagsToModel
{
    use AsAction;

    public function handle(array $tagNames, mixed $model): void
    {
        $tags = collect();
        foreach ($tagNames as $tagName) {
            $tags->push(Tag::firstOrCreate(['name' => $tagName]));
        }

        $model->tags()->sync($tags->pluck('id'));
    }
}
