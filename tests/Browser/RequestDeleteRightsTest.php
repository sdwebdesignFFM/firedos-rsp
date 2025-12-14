<?php

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\User;
use App\Notifications\DeleteRightsRequestNotification;
use Illuminate\Support\Facades\Notification;

use function Pest\Laravel\actingAs;

it('shows request delete rights menu option when user lacks delete permission', function () {
    $owner = User::factory()->create();
    $user = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    actingAs($user);

    $page = visit(route('folders.show', $folder));

    $page->click('[data-testid="folder-menu"]')
        ->assertSee('Löschrechte anfordern')
        ->assertDontSee('Delete');
});

it('sends notification when requesting delete rights via browser', function () {
    Notification::fake();

    $owner = User::factory()->create();
    $user = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    actingAs($user);

    $page = visit(route('folders.show', $folder));

    $page->click('[data-testid="folder-menu"]')
        ->click('Löschrechte anfordern')
        ->waitForText('Anfrage gesendet');

    Notification::assertSentTo($owner, DeleteRightsRequestNotification::class);
});

it('hides request delete rights when user already has delete permission', function () {
    $owner = User::factory()->create();
    $user = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::DELETE,
    ]);

    actingAs($user);

    $page = visit(route('folders.show', $folder));

    $page->click('[data-testid="folder-menu"]')
        ->assertDontSee('Löschrechte anfordern')
        ->assertSee('Delete');
});
