<?php

use App\Models\StickyNote;

it('should like a sticky note', function () {
    $stickyNote = StickyNote::factory()
        ->forBoard()
        ->forUser()
        ->create();

    $this->actingAs($stickyNote->user)
        ->post(route('sticky-notes.likes.store', $stickyNote));

    expect($stickyNote->likes()->count())->toBe(1);
});
