<?php

use App\Models\ExternalUser;
use App\Models\File;
use App\Models\Share;

it('has a token', function () {
    $externalUser = ExternalUser::factory()->create();
    expect($externalUser->token)->toBeString();
    expect(strlen($externalUser->token))->toBeLessThanOrEqual(64);
});

it('has many shares', function () {
    $admin = createAdmin();

    $externalUser = ExternalUser::factory()->create();

    $share = Share::factory()
        ->for(File::factory(), 'shareable')
        ->create([
            'owner_id' => $admin->id,
            'external_user_id' => $externalUser->id,
        ]);

    expect($externalUser->shares)->toHaveCount(1);
});

it('has many files', function () {
    $admin = createAdmin();

    $externalUser = ExternalUser::factory()->create();

    $share = Share::factory()
        ->for(File::factory(), 'shareable')
        ->create([
            'owner_id' => $admin->id,
            'external_user_id' => $externalUser->id,
        ]);

    expect($externalUser->files)->toHaveCount(1);
});
