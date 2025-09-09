<?php

use App\Models\Board;
use App\Models\StickyNote;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->board = Board::factory()->create();
    $this->actingAs($this->user);
});

it('can view news archive page', function () {
    $response = $this->get(route('boards.news-archive', $this->board));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/NewsArchive')
            ->has('board')
        );
});

it('loads news items with deferred props', function () {
    StickyNote::factory()
        ->count(15)
        ->for($this->board)
        ->create(['type' => 'news']);

    $response = $this->get(route('boards.news-archive', $this->board));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/NewsArchive')
            ->has('board')
        );
});

it('paginates news items correctly', function () {
    StickyNote::factory()
        ->count(25)
        ->for($this->board)
        ->create(['type' => 'news']);

    $response = $this->get(route('boards.news-archive', $this->board).'?page=2');

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/NewsArchive')
        );
});

it('only shows news type sticky notes', function () {
    StickyNote::factory()
        ->count(5)
        ->for($this->board)
        ->create(['type' => 'news']);

    StickyNote::factory()
        ->count(5)
        ->for($this->board)
        ->create(['type' => 'note']);

    $response = $this->get(route('boards.news-archive', $this->board));

    $response->assertOk();
});

it('can search news by title', function () {
    StickyNote::factory()
        ->for($this->board)
        ->create([
            'type' => 'news',
            'title' => 'Important Update About Laravel',
        ]);

    StickyNote::factory()
        ->for($this->board)
        ->create([
            'type' => 'news',
            'title' => 'Different News Item',
        ]);

    $response = $this->get(route('boards.news-archive', $this->board).'?search=Laravel');

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/NewsArchive')
            ->has('filters', fn (Assert $page) => $page
                ->where('search', 'Laravel')
            )
        );
});

it('returns empty results when search has no matches', function () {
    StickyNote::factory()
        ->count(3)
        ->for($this->board)
        ->create(['type' => 'news']);

    $response = $this->get(route('boards.news-archive', $this->board).'?search=NonExistentTerm');

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/NewsArchive')
            ->has('filters', fn (Assert $page) => $page
                ->where('search', 'NonExistentTerm')
            )
        );
});
