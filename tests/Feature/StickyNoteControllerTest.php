<?php

use App\Models\StickyNote;
use App\Models\User;
use Inertia\Testing\Assert;

it('can list sticky notes', function () {
    $user = User::factory()->create();
    $stickyNotes = StickyNote::factory(20)->create();

    $this->actingAs($user)
        ->get(route('sticky-notes.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('StickyNotes/Index'))
        ->assertJsonCount(10, 'data');
});

it('can list sticky notes by type', function () {
    //
})->todo();

it('can create a sticky note', function () {
    //
})->todo();

it('can show a sticky note', function () {
    //
})->todo();

it('can delete a sticky note', function () {
    //
})->todo();
