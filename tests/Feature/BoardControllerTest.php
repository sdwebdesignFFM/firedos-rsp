<?php

use App\Models\Enums\StickyNoteType;
use App\Models\StickyNote;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

it('can list sticky notes on a board', function () {
    $user = User::factory()->create();
    $stickyNotes = StickyNote::factory(20)->create([
        'type' => StickyNoteType::NEWS,
    ]);

    $this->actingAs($user)
        ->get(route('boards.show', $stickyNotes->first()->board))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Boards/Show')
            ->has('pinnedNews')
            ->has('unpinnedNews'));
});
