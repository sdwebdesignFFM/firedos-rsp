<?php

use App\Models\ForumCategory;
use App\Models\User;

it('should create a new forum Category', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $data = [
        'title' => 'Test Category',
        'description' => 'Test Description',
    ];

    $this->actingAs($partner)
        ->post(route('forum-categories.store'), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('forum-categories.store'), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('forum_categories', [
        'title' => 'Test Category',
        'description' => 'Test Description',
    ]);
});

it('should delete a forum category', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $category = ForumCategory::factory()->create();

    $data = [
        'title' => 'New Title',
        'description' => 'New Description',
    ];

    $this->actingAs($partner)
        ->delete(route('forum-categories.destroy', $category))
        ->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('forum-categories.destroy', $category))
        ->assertRedirect();

    $this->assertModelMissing($category);
});
