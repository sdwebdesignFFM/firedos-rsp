<?php

use App\Models\User;
use App\Models\UserSetting;

it('belongs to a user', function () {
    $user = User::factory()->create();
    $setting = UserSetting::factory()->create([
        'user_id' => $user->id,
    ]);

    expect($setting->user->id)->toEqual($user->id);
    expect($setting->user)->toBeInstanceOf(User::class);
});
