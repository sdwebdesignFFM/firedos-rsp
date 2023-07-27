<?php

use App\Models\Board;
use App\Models\Enums\LocaleType;
use App\Models\Enums\StickyNoteType;
use App\Models\StickyNote;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

it('can list sticky notes', function () {
    $user = User::factory()->create();
    $stickyNotes = StickyNote::factory(20)
        ->forBoard()
        ->create();

    $this->actingAs($user)
        ->get(route('sticky-notes.index', $stickyNotes->first()->board))
        ->assertOk()
        ->assertJsonCount(12, 'data');
});

it('can list sticky notes by type', function () {
    //
})->todo();

it('can create a sticky note', function () {
    $user = User::factory()->create();
    $board = Board::factory()->create();
    $data = [
        'type' => StickyNoteType::NEWS->value,
        'title' => '::title::',
        'body' => '::body::',
        'locale' => LocaleType::EN->value,
    ];

    $this->actingAs($user)
        ->post(route('sticky-notes.store', $board), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('sticky_notes', array_merge(
        $data,
        ['user_id' => $user->id, 'board_id' => $board->id]
    ));
});

it('can create a sticky note with an image', function () {
    $user = User::factory()->create();
    $board = Board::factory()->create();
    $data = [
        'type' => StickyNoteType::NEWS->value,
        'title' => '::title::',
        'body' => '::body::',
        'image' => UploadedFile::fake()->image('image.jpg'),
        'locale' => LocaleType::EN->value,
    ];

    $this->actingAs($user)
        ->post(route('sticky-notes.store', $board), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('sticky_notes', array_merge(
        Arr::except($data, 'image'),
        ['user_id' => $user->id, 'board_id' => $board->id]
    ));

    $this->assertDatabaseHas('media', [
        'model_type' => 'sticky_note',
        'model_id' => StickyNote::first()->id,
        'collection_name' => 'sticky-note-images',
    ]);
});

it('can show a sticky note', function () {
    $user = User::factory()->create();
    $stickyNote = StickyNote::factory()->forBoard()->create();

    $this->actingAs($user)
        ->get(route('sticky-notes.show', $stickyNote))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Boards/StickyNotes/Show')
                ->has(
                    'stickyNote',
                    fn (AssertableInertia $page) => $page
                        ->where('data.id', $stickyNote->id)
                        ->where('data.title', $stickyNote->title)
                        ->where('data.body', $stickyNote->body)
                        ->etc()
                )
        );
});

it('can update a sticky note', function () {
    $user = User::factory()->create();
    $stickyNote = StickyNote::factory()->forBoard()->create();

    $this->actingAs($user)
        ->put(route('sticky-notes.update', $stickyNote), [
            'title' => '::title::',
            'body' => '::body::',
        ])
        ->assertRedirect();
});

it('can delete a sticky note', function () {
    /** @var TestCase $this */
    $user = User::factory()->create();
    $stickyNote = StickyNote::factory()->forBoard()->create();

    $this->actingAs($user)
        ->delete(route('sticky-notes.destroy', $stickyNote))
        ->assertRedirect(route('boards.show', $stickyNote->board));
});
