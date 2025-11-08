<?php

use App\Models\Enums\LocaleType;
use App\Models\Enums\StickyNoteType;
use App\Models\StickyNote;
use App\Models\Translation;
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

it('can list sticky notes on a board translated to users locale', function () {
    $germanUser = User::factory()->create([
        'locale' => LocaleType::DE,
    ]);

    $englishUser = User::factory()->create([
        'locale' => LocaleType::EN,
    ]);

    $stickyNote = StickyNote::factory()->for($germanUser)->create([
        'type' => StickyNoteType::NEWS,
        'is_pinned' => true,
        'title' => 'Nachricht',
        'body' => 'Inhalt',
        'locale' => LocaleType::DE,
        'is_public' => true,
    ]);

    expect(Translation::count())->toBe(2);

    $this->actingAs($englishUser)
        ->get(route('boards.show', $stickyNote->board))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Boards/Show')
            ->has('pinnedNews'))
        ->assertSee('::translated text::');
});
