<?php

use App\Actions\AssignTagsToModel;
use App\Models\File;
use App\Models\Tag;
use Illuminate\Support\Arr;

it('should assign many tags to a model', function () {
    $tags = Tag::factory(3)->create();
    $this->assertDatabaseCount('tags', 3);

    $file = File::factory()->create();
    AssignTagsToModel::run($tags->pluck('name')->toArray(), $file);

    expect($file->fresh()->tags->pluck('name')->toArray())->toBe($tags->pluck('name')->toArray());
    $this->assertDatabaseCount('tags', 3);
});

it('should remove many tags from a model', function () {
    $file = File::factory()
        ->hasAttached(Tag::factory(3))
        ->create();
    $this->assertDatabaseCount('tags', 3);

    $tagNames = Arr::except($file->tags->pluck('name')->toArray(), 1);

    AssignTagsToModel::run($tagNames, $file);
    expect($file->fresh()->tags->count())->toBe(2);
    $this->assertDatabaseCount('tags', 3);
});

it('should create a tag for a model if not present', function () {
    $tagNames = [
        '::tag1::',
        '::tag2::',
        '::tag3::',
    ];
    $this->assertDatabaseCount('tags', 0);


    $file = File::factory()->create();
    AssignTagsToModel::run($tagNames, $file);

    expect($file->fresh()->tags->pluck('name')->toArray())->toBe($tagNames);
    $this->assertDatabaseCount('tags', 3);
});
