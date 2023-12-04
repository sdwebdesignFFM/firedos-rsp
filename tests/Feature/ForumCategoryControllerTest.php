<?php

use App\Models\User;

it('should create a new ForumCategory', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('forum-categories.store'), [
            'title' => 'Test Category',
            'description' => 'Test Description',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('forum_categories', [
        'title' => 'Test Category',
        'description' => 'Test Description',
    ]);
});
