<?php

use App\Models\StickyNote;

it('should unlike a model', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    $this->actingAs($stickyNote->user)
        ->post(route('sticky-notes.likes.store', $stickyNote));

    expect($stickyNote->likes()->count())->toBe(1);

    $this->actingAs($stickyNote->user)
        ->delete(route('likes.destroy', $stickyNote->likes->first()));

    expect($stickyNote->likes()->count())->toBe(0);
});
