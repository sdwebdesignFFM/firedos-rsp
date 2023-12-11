<?php

use App\Actions\UpdateOrCreateUserSettings;
use App\Models\Enums\UserSettingType;
use App\Models\User;

it('should create a user setting', function () {
    $user = User::factory()->create();
    $data = [
        ['key' => UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value, 'value' => 'bar'],
        ['key' => UserSettingType::GET_FORUM_MAILS_ONCE_A_DAY->value, 'value' => 'qux'],
    ];

    UpdateOrCreateUserSettings::run($user, $data);

    expect($user->userSettings()->get())->toHaveCount(2);
    expect($user->userSettings()
        ->where('key', UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value)
        ->first()->value)
        ->toBe('bar');

    expect($user->userSettings()
        ->where('key', UserSettingType::GET_FORUM_MAILS_ONCE_A_DAY->value)
        ->first()->value)
        ->toBe('qux');
});

it('should update a user setting', function () {
    $user = User::factory()->create();
    $userSetting = $user->userSettings()->create([
        'key' => UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value,
        'value' => 'bar',
    ]);

    $data = [
        ['key' => UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value, 'value' => 'baz'],
    ];

    UpdateOrCreateUserSettings::run($user, $data);

    expect($user->userSettings()->get())->toHaveCount(1);
    expect($user->userSettings()
        ->where('key', UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value)
        ->first()->value)
        ->toBe('baz');
});

it('should update and create a user setting', function () {
    $user = User::factory()->create();
    $userSetting = $user->userSettings()->create([
        'key' => UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value,
        'value' => 'bar',
    ]);

    $data = [
        ['key' => UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value, 'value' => 'baz'],
        ['key' => UserSettingType::GET_FORUM_MAILS_ONCE_A_DAY->value, 'value' => 'corge'],
    ];

    UpdateOrCreateUserSettings::run($user, $data);

    expect($user->userSettings()->get())->toHaveCount(2);

    expect($user->userSettings()
        ->where('key', UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value)
        ->first()->value)
        ->toBe('baz');
    expect($user->userSettings()
        ->where('key', UserSettingType::GET_FORUM_MAILS_ONCE_A_DAY->value)
        ->first()->value)
        ->toBe('corge');
});
