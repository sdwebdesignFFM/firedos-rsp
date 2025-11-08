<?php

use App\Models\ForumCategory;
use App\Models\User;
use App\Notifications\ForumThreadApprovalRequestNotification;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\actingAs;

test('admin receives notification when forum thread requires approval', function () {
    Notification::fake();

    $admin = createAdmin();
    $user = User::factory()->create();
    $category = ForumCategory::factory()->create();

    actingAs($user)
        ->postJson(route('threads.store'), [
            'title' => 'Test Thread',
            'body' => 'Test content',
            'categoryId' => $category->id,
        ])
        ->assertRedirect();

    Notification::assertSentTo($admin, ForumThreadApprovalRequestNotification::class);
});

test('admin does not receive notification when admin creates forum thread', function () {
    Notification::fake();

    $admin = createAdmin();
    $category = ForumCategory::factory()->create();

    actingAs($admin)
        ->postJson(route('threads.store'), [
            'title' => 'Test Thread',
            'body' => 'Test content',
            'categoryId' => $category->id,
        ])
        ->assertRedirect();

    Notification::assertNotSentTo($admin, ForumThreadApprovalRequestNotification::class);
});

test('pending forum threads are included in admin pending approvals', function () {
    $admin = createAdmin();
    $user = User::factory()->create();
    $category = ForumCategory::factory()->create();

    $user->threads()->create([
        'title' => 'Pending Thread',
        'body' => 'Test content',
        'forum_category_id' => $category->id,
        'latest_posted_at' => now(),
        'published_at' => null,
    ]);

    actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('pendingApprovalsCount', 1)
            ->has('pendingApprovals', 1));
});

test('admin receives database notification when forum thread requires approval', function () {
    $admin = createAdmin();
    $user = User::factory()->create();
    $category = ForumCategory::factory()->create();

    actingAs($user)
        ->postJson(route('threads.store'), [
            'title' => 'Test Thread',
            'body' => 'Test content',
            'categoryId' => $category->id,
        ])
        ->assertRedirect();

    expect($admin->unreadNotifications)->toHaveCount(1);
    expect($admin->unreadNotifications->first()->type)->toBe(ForumThreadApprovalRequestNotification::class);
    expect($admin->unreadNotifications->first()->data)->toHaveKeys(['thread_id', 'thread_title', 'author_name']);
});
