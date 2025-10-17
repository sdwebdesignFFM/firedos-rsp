<?php

use App\Models\User;

it('should create a user setting', function () {
    $user = User::factory()->create();
    $data = [
        'settings' => [
            [
                'key' => 'hasCollapsedLeftSidebar',
                'value' => true,
            ],
        ],
    ];

    $this->actingAs($user)
        ->post(route('user-settings.store'), $data)
        ->assertRedirect();

    expect($user->userSettings()->get())->toHaveCount(1)
        ->first()
        ->value
        ->toBeTrue();
});

it('should update a user setting', function () {
    $user = User::factory()->create();
    $setting = $user->userSettings()->create([
        'key' => 'hasCollapsedLeftSidebar',
        'value' => false,
    ]);

    $data = [
        'settings' => [
            [
                'key' => 'hasCollapsedLeftSidebar',
                'value' => true,
            ],
        ],
    ];

    $this->actingAs($user)
        ->post(route('user-settings.store'), $data)
        ->assertRedirect();

    expect($user->userSettings()->get())->toHaveCount(1)
        ->first()
        ->value
        ->toBeTrue();
});

it('should allow to update multiple user settings', function () {
    $user = User::factory()->create();
    $setting = $user->userSettings()->create([
        'key' => 'hasCollapsedLeftSidebar',
        'value' => false,
    ]);

    $data = [
        'settings' => [
            [
                'key' => 'hasCollapsedLeftSidebar',
                'value' => true,
            ],
            [
                'key' => 'getMailForumsOnceADay',
                'value' => false,
            ],
        ],
    ];

    $this->actingAs($user)
        ->post(route('user-settings.store'), $data)
        ->assertRedirect();

    expect($user->userSettings()->get())->toHaveCount(2);
    expect($user->userSettings()->where('key', 'hasCollapsedLeftSidebar')->first()->value)->toBeTrue();
    expect($user->userSettings()->where('key', 'getMailForumsOnceADay')->first()->value)->toBeFalse();
});

it('should validate the correct key/value pairs', function () {
    $user = User::factory()->create();
    $data = [
        'settings' => [
            [
                'key' => 'hasCollapsedLeftSidebar',
                'value' => 'bar',
            ],
            [
                'key' => 'getMailForumsOnceADay',
                'value' => 'bar',
            ],
        ],
    ];

    $this->actingAs($user)
        ->post(route('user-settings.store'), $data)
        ->assertInvalid();
});
