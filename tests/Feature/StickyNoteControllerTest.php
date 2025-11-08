<?php

use App\Models\Board;
use App\Models\Enums\LocaleType;
use App\Models\Enums\StickyNoteType;
use App\Models\StickyNote;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Inertia\Testing\AssertableInertia;

it('can list sticky notes', function () {
    $user = User::factory()->create();
    $stickyNotes = StickyNote::factory(20)
        ->forBoard()
        ->create(['is_public' => true]);

    $this->actingAs($user)
        ->get(route('sticky-notes.index', $stickyNotes->first()->board))
        ->assertOk()
        ->assertJsonCount(12, 'data');
});

it('can create a news', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $board = Board::factory()->create();
    $data = [
        'type' => StickyNoteType::NEWS->value,
        'title' => '::title::',
        'body' => '::body::',
        'locale' => LocaleType::EN->value,
    ];

    $this->actingAs($partner)
        ->post(route('sticky-notes.store', $board), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('sticky-notes.store', $board), [
            'type' => StickyNoteType::NEWS->value,
            'title' => '::title::',
            'body' => '::body::',
        ])
        ->assertInvalid('locale');

    $this->actingAs($admin)
        ->post(route('sticky-notes.store', $board), $data)
        ->assertRedirect();

    $this->assertDatabaseCount('sticky_notes', 1);
    $this->assertDatabaseHas('sticky_notes', array_merge(
        $data,
        ['user_id' => $admin->id, 'board_id' => $board->id]
    ));
});

it('can create a note', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $board = Board::factory()->create();
    $data = [
        'type' => StickyNoteType::NOTE->value,
        'title' => '::title::',
        'body' => '::body::',
        'locale' => LocaleType::EN->value,
    ];

    $this->actingAs($partner)
        ->post(route('sticky-notes.store', $board), $data)
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('sticky-notes.store', $board), $data)
        ->assertRedirect();

    $this->assertDatabaseCount('sticky_notes', 2);
    $this->assertDatabaseHas('sticky_notes', array_merge(
        $data,
        ['user_id' => $admin->id, 'board_id' => $board->id]
    ));

    $this->assertDatabaseHas('sticky_notes', array_merge(
        $data,
        ['user_id' => $partner->id, 'board_id' => $board->id]
    ));
});

it('can create a sticky note with an image', function () {
    $user = createAdmin();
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
    $stickyNote = StickyNote::factory()->forBoard()->create(['is_public' => true]);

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

it('can update a sticky note by its owner', function () {
    $user = createAdmin();
    $stickyNote = StickyNote::factory()->forBoard()->create();

    $this->actingAs($user)
        ->put(route('sticky-notes.update', $stickyNote), [
            'title' => '::title::',
            'body' => '::body::',
        ])
        ->assertRedirect();
});

it('can update a sticky note by an admin', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $stickyNote = StickyNote::factory()->forBoard()->create([
        'type' => StickyNoteType::NOTE->value,
    ]);

    $this->actingAs($partner)
        ->put(route('sticky-notes.update', $stickyNote), [
            'title' => '::title::',
            'body' => '::body::',
            'locale' => LocaleType::EN->value,
        ])
        ->assertForbidden();

    $this->actingAs($admin)
        ->put(route('sticky-notes.update', $stickyNote), [
            'title' => '::title::',
            'body' => '::body::',
            'locale' => LocaleType::EN->value,
        ])
        ->assertRedirect();
});

it('can delete a sticky note', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $stickyNote = StickyNote::factory()->forBoard()->create();

    $this->actingAs($partner)
        ->delete(route('sticky-notes.destroy', $stickyNote))
        ->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('sticky-notes.destroy', $stickyNote))
        ->assertRedirect();
});
