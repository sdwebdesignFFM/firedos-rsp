<?php

use App\Models\File;
use App\Models\Tag;
use Illuminate\Support\Facades\Artisan;

it('should morphed by many files', function () {
    $tag = Tag::factory()->create();

    $file = File::factory()->create();

    $tag->files()->attach($file);

    expect($tag->files)->toHaveCount(1);
    expect($tag->files->first())->toBeInstanceOf(File::class);
});

it('should prune all unused tags', function () {
    $tags = Tag::factory(3)->create();
    $file = File::factory()->hasAttached(Tag::factory(3))->create();

    $this->assertDatabaseCount('tags', 6);

    Artisan::call('model:prune');

    $this->assertDatabaseCount('tags', 3);
});
