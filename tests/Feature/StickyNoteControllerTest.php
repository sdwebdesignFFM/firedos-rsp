<?php

use App\Models\Board;
use App\Models\Enums\StickyNoteType;
use App\Models\StickyNote;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Inertia\Testing\Assert;

it('can list sticky notes', function () {
    $user = User::factory()->create();
    $stickyNotes = StickyNote::factory(20)
        ->forBoard()
        ->create();

    $this->actingAs($user)
        ->get(route('sticky-notes.index', $stickyNotes->first()->board))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('StickyNotes/Index'))
        ->assertJsonCount(10, 'data');
})->todo();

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
    ];

    $this->actingAs($user)
        ->post(route('sticky-notes.store', $board), $data)
        ->assertCreated();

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
    ];

    $this->actingAs($user)
        ->post(route('sticky-notes.store', $board), $data)
        ->assertCreated();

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
    //
})->todo();

it('can delete a sticky note', function () {
    //
})->todo();
