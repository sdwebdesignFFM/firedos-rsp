<?php

use App\Models\StickyNote;
use Tests\TestCase;

it('should unlike a model', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    $this->actingAs($stickyNote->user)
        ->post(route('sticky-notes.likes.store', $stickyNote));

    expect($stickyNote->likes()->count())->toBe(1);

    $this->actingAs($stickyNote->user)
        ->delete(route('likes.destroy', $stickyNote->likes->first()))
        ->assertRedirect();

    expect($stickyNote->likes()->count())->toBe(0);
});

it('should not redirect if x-no-redirect header is set', function () {
    /** @var TestCase $this */
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    $like = $stickyNote->like($stickyNote->user);

    $this->actingAs($stickyNote->user)
        ->delete(route('likes.destroy', $like), [], [
            'X-No-Redirect' => true,
        ])
        ->assertNoContent();
});
