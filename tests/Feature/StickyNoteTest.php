<?php

use App\Models\Board;
use App\Models\Comment;
use App\Models\StickyNote;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

it('has media', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    Storage::fake('public');
    $image = UploadedFile::fake()->image('image.jpg');
    $stickyNote->addMedia($image)->toMediaCollection('images');
    expect($stickyNote->getFirstMedia('images'))->not()->toBeNull();
    expect($stickyNote->media->first())->toBeInstanceOf(Media::class);
});

it('belongs to a board', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    expect($stickyNote->board)->not()->toBeNull();
    expect($stickyNote->board)->toBeInstanceOf(Board::class);
});

it('belongs to a user', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    expect($stickyNote->user)->not()->toBeNull();
    expect($stickyNote->user)->toBeInstanceOf(User::class);
});

it('can have a parent', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->hasParent()
        ->create();

    expect($stickyNote->parent)->not()->toBeNull();
    expect($stickyNote->parent)->toBeInstanceOf(StickyNote::class);
});

it('has children', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->hasChildren()
        ->create();

    expect($stickyNote->children)->not()->toBeEmpty();
    expect($stickyNote->children->first())->toBeInstanceOf(StickyNote::class);
});

it('has comments', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->hasComments()
        ->create();

    expect($stickyNote->comments)->not()->toBeEmpty();
    expect($stickyNote->comments->first())->toBeInstanceOf(Comment::class);
});

it('can be set to private', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    expect($stickyNote->is_public)->toBeFalse();

    $stickyNote->setPrivate();

    expect($stickyNote->fresh()->is_public)->toBeFalse();
});

it('can be set to public', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    expect($stickyNote->is_public)->toBeFalse();

    $stickyNote->setPublic();

    expect($stickyNote->fresh()->is_public)->toBeTrue();
});

it('can be pinned', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    expect($stickyNote->is_pinned)->toBeFalse();

    $stickyNote->pin();

    expect($stickyNote->fresh()->is_pinned)->toBeTrue();
});

it('can be unpinned', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create([
            'is_pinned' => true,
        ]);

    expect($stickyNote->is_pinned)->toBeTrue();

    $stickyNote->unpin();

    expect($stickyNote->fresh()->is_pinned)->toBeFalse();
});

it('should be likeable', function () {
    $user = User::factory()->create();
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    expect($stickyNote->isLikedBy(auth()->user()))->toBeFalse();

    $this->actingAs($user);
    $stickyNote->like();

    expect($stickyNote->fresh()->isLikedBy(auth()->user()))->toBeTrue();
});
