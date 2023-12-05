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

    $this->assertDatabaseHas('user_settings', [
        'user_id' => $user->id,
        'key' => UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value,
        'value' => json_encode('bar'),
    ]);
    $this->assertDatabaseCount('user_settings', 2);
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

    $this->assertDatabaseHas('user_settings', [
        'user_id' => $user->id,
        'key' => UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value,
        'value' => json_encode('baz'),
    ]);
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

    $this->assertDatabaseHas('user_settings', [
        'user_id' => $user->id,
        'key' => UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value,
        'value' => json_encode('baz'),
    ]);
    $this->assertDatabaseHas('user_settings', [
        'user_id' => $user->id,
        'key' => UserSettingType::GET_FORUM_MAILS_ONCE_A_DAY->value,
        'value' => json_encode('corge'),
    ]);

    $this->assertDatabaseCount('user_settings', 2);
});
