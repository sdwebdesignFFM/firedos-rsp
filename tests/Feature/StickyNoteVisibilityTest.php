<?php

use App\Models\Board;
use App\Models\User;

use function Pest\Laravel\actingAs;

test('partner can see their own unpublished sticky note in list', function () {
    $partner = User::factory()->create()->givePermissionTo('create notes');
    $board = Board::factory()->create();

    $ownNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'My Unpublished Note',
        'body' => 'Test content',
        'user_id' => $partner->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    actingAs($partner)
        ->get(route('sticky-notes.index', $board))
        ->assertOk()
        ->assertSee('My Unpublished Note');
});

test('partner can access their own unpublished sticky note by direct url', function () {
    $partner = User::factory()->create()->givePermissionTo('create notes');
    $board = Board::factory()->create();

    $ownNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'My Unpublished Note',
        'body' => 'Test content',
        'user_id' => $partner->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    actingAs($partner)
        ->get(route('sticky-notes.show', $ownNote))
        ->assertOk();
});

test('partner cannot see other users unpublished sticky notes in list', function () {
    $partner = User::factory()->create()->givePermissionTo('create notes');
    $otherUser = User::factory()->create();
    $board = Board::factory()->create();

    $othersNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'Others Unpublished Note',
        'body' => 'Test content',
        'user_id' => $otherUser->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    actingAs($partner)
        ->get(route('sticky-notes.index', $board))
        ->assertOk()
        ->assertDontSee('Others Unpublished Note');
});

test('partner cannot access other users unpublished sticky note by direct url', function () {
    $partner = User::factory()->create()->givePermissionTo('create notes');
    $otherUser = User::factory()->create();
    $board = Board::factory()->create();

    $othersNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'Others Unpublished Note',
        'body' => 'Test content',
        'user_id' => $otherUser->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    actingAs($partner)
        ->get(route('sticky-notes.show', $othersNote))
        ->assertForbidden();
});

test('partner can see all published sticky notes regardless of owner', function () {
    $partner = User::factory()->create()->givePermissionTo('create notes');
    $otherUser = User::factory()->create();
    $board = Board::factory()->create();

    $publishedNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'Published Note',
        'body' => 'Test content',
        'user_id' => $otherUser->id,
        'locale' => 'EN',
        'is_public' => true,
    ]);

    actingAs($partner)
        ->get(route('sticky-notes.index', $board))
        ->assertOk()
        ->assertSee('Published Note');

    actingAs($partner)
        ->get(route('sticky-notes.show', $publishedNote))
        ->assertOk();
});

test('admin can see all sticky notes published and unpublished', function () {
    $admin = createAdmin();
    $partner = User::factory()->create();
    $board = Board::factory()->create();

    $unpublishedNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'Unpublished Note',
        'body' => 'Test content',
        'user_id' => $partner->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    $publishedNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'Published Note',
        'body' => 'Test content',
        'user_id' => $partner->id,
        'locale' => 'EN',
        'is_public' => true,
    ]);

    actingAs($admin)
        ->get(route('sticky-notes.index', $board))
        ->assertOk()
        ->assertSee('Unpublished Note')
        ->assertSee('Published Note');

    actingAs($admin)
        ->get(route('sticky-notes.show', $unpublishedNote))
        ->assertOk();
});

test('board news feed only shows published news to non-admins unless they own it', function () {
    $partner = User::factory()->create()->givePermissionTo('create notes');
    $otherUser = User::factory()->create();
    $board = Board::factory()->create();

    $ownUnpublishedNews = $board->stickyNotes()->create([
        'type' => 'news',
        'title' => 'My Unpublished News',
        'body' => 'Test content',
        'user_id' => $partner->id,
        'locale' => 'EN',
        'is_public' => false,
        'is_pinned' => true,
    ]);

    $othersUnpublishedNews = $board->stickyNotes()->create([
        'type' => 'news',
        'title' => 'Others Unpublished News',
        'body' => 'Test content',
        'user_id' => $otherUser->id,
        'locale' => 'EN',
        'is_public' => false,
        'is_pinned' => false,
    ]);

    $publishedNews = $board->stickyNotes()->create([
        'type' => 'news',
        'title' => 'Published News',
        'body' => 'Test content',
        'user_id' => $otherUser->id,
        'locale' => 'EN',
        'is_public' => true,
        'is_pinned' => false,
    ]);

    actingAs($partner)
        ->get(route('boards.show', $board))
        ->assertOk()
        ->assertSee('My Unpublished News')
        ->assertDontSee('Others Unpublished News')
        ->assertSee('Published News');
});

test('news archive only shows published news to non-admins unless they own it', function () {
    $partner = User::factory()->create()->givePermissionTo('create notes');
    $otherUser = User::factory()->create();
    $board = Board::factory()->create();

    $ownUnpublishedNews = $board->stickyNotes()->create([
        'type' => 'news',
        'title' => 'My Unpublished News',
        'body' => 'Test content',
        'user_id' => $partner->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    $othersUnpublishedNews = $board->stickyNotes()->create([
        'type' => 'news',
        'title' => 'Others Unpublished News',
        'body' => 'Test content',
        'user_id' => $otherUser->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    $publishedNews = $board->stickyNotes()->create([
        'type' => 'news',
        'title' => 'Published News',
        'body' => 'Test content',
        'user_id' => $otherUser->id,
        'locale' => 'EN',
        'is_public' => true,
    ]);

    actingAs($partner)
        ->get(route('boards.news-archive', $board))
        ->assertOk()
        ->assertSee('My Unpublished News')
        ->assertDontSee('Others Unpublished News')
        ->assertSee('Published News');
});
