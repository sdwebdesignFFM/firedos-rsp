<?php

use App\Models\ForumCategory;
use Illuminate\Support\Collection;

it('has threads', function () {
    $category = ForumCategory::factory()
        ->hasThreads()
        ->create();

    expect($category->threads)->toBeInstanceOf(Collection::class);
});

it('creates a slug', function () {
    $category = ForumCategory::create([
        'title' => 'My First Category',
    ]);

    expect($category->slug)->toBe('my-first-category');
});
