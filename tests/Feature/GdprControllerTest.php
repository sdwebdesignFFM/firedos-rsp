<?php

use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\actingAs;

it('can render the gdpr index page', function () {
    actingAs(createPartner([
        'gdpr_accepted_at' => null,
    ]))
        ->get(route('gdpr.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Gdpr/Index'));
});

it('should only render the gdpr page if the user has not accepted it', function () {
    actingAs(createPartner([
        'gdpr_accepted_at' => now(),
    ]))
        ->get(route('gdpr.index'))
        ->assertRedirect(route('dashboard'));
});

it('should render the gdpr page from every other route if the user has not accepted it', function () {
    actingAs(createPartner([
        'gdpr_accepted_at' => null,
    ]))
        ->get(route('dashboard'))
        ->assertRedirect(route('gdpr.index'));
});

it('should redirect to the last page after the user has accepted it', function () {
    $user = createPartner([
        'gdpr_accepted_at' => null,
    ]);

    actingAs($user)
        ->get(route('profile.edit'))
        ->assertRedirect(route('gdpr.index'));

    expect(session('url.intended'))->toBe(route('profile.edit'));
    actingAs($user)
        ->post(route('gdpr.store'), [
            'gdpr_accepted_at' => true,
            'gdpr_visible_to_other_users' => true,
            'gdpr_chats_and_messages' => true,
        ])
        ->assertRedirect(route('profile.edit'));

    expect($user->refresh()->gdpr_accepted_at)->not->toBeNull();
});

it('should require yearly gdpr acceptance', function () {
    $user = createPartner([
        'gdpr_accepted_at' => now()->subYear()->subDay(),
    ]);

    actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('gdpr.index'));

    $user->update(['gdpr_accepted_at' => now()->subYear()->addDay()]);

    actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();
});
