<?php

use App\Models\StickyNote;
use App\Models\User;

it('should pin a sticky note', function () {
    $user = User::factory()->create();
    $stickyNote = StickyNote::factory()->create();

    $this->actingAs($user)
        ->post(route('pinned-sticky-notes.store', $stickyNote))
        ->assertNoContent();

    $this->assertDatabaseHas('sticky_notes', [
        'id' => $stickyNote->id,
        'is_pinned' => true,
    ]);
});

it('should unpin a sticky note', function () {
    $user = User::factory()->create();
    $stickyNote = StickyNote::factory()->create([
        'is_pinned' => true,
    ]);

    $stickyNote->unpin();

    $this->actingAs($user)
        ->delete(route('pinned-sticky-notes.destroy', $stickyNote))
        ->assertNoContent();

    $this->assertDatabaseHas('sticky_notes', [
        'id' => $stickyNote->id,
        'is_pinned' => false,
    ]);
});
