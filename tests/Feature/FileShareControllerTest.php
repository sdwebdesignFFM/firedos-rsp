<?php

use App\Mail\FileSharedExternalMail;
use App\Models\Enums\SharePermissionType;
use App\Models\ExternalUser;
use App\Models\File;
use App\Models\Group;
use App\Notifications\FileSharedInternalNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

it('should create a share for a file', function () {
    $admin = createAdmin();
    $group = Group::factory()->create();
    $anotherUser = createPartner();
    $sharedFile = File::factory()
        ->for($admin, 'owner')
        ->create([
            'folder_id' => $admin->getRootFolder()->id,
        ]);

    $data = [
        'userShares' => [
            [
                'internal_user_id' => $anotherUser->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
        'groupShares' => [
            [
                'group_id' => $group->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
    ];

    $this->actingAs($anotherUser)
        ->post(route('files.shares.upsert', $sharedFile), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('files.shares.upsert', $sharedFile), $data)
        ->assertRedirect();

    $this->assertDatabaseCount('shares', 2);
    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'shared_with_id' => $anotherUser->id,
        'permission' => SharePermissionType::READ,
    ]);
    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);
});

it('should send an email to a single user and all group members when sharing a file', function () {
    $admin = createAdmin();
    $group = Group::factory()->create();
    $group->users()->attach(createStaff());
    $anotherUser = createPartner();

    $sharedFile = File::factory()
        ->for($admin, 'owner')
        ->create([
            'folder_id' => $admin->getRootFolder()->id,
        ]);

    $data = [
        'userShares' => [
            [
                'internal_user_id' => $anotherUser->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
        'groupShares' => [
            [
                'group_id' => $group->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
    ];

    Notification::fake();

    $this->actingAs($admin)
        ->post(route('files.shares.upsert', $sharedFile), $data)
        ->assertRedirect();

    Notification::assertSentToTimes($anotherUser, FileSharedInternalNotification::class, 1);

    $group->users->each(function ($user) {
        Notification::assertSentToTimes($user, FileSharedInternalNotification::class, 1);
    });
});

it('should update a share for a file', function () {
    $user = createAdmin();
    $group = Group::factory()->create();
    $sharedFile = File::factory()
        ->for($user, 'owner')
        ->create([
            'folder_id' => $user->getRootFolder()->id,
        ]);

    $userToShareWith = createPartner();
    $share = $sharedFile->shares()->create([
        'owner_id' => $user->id,
        'shared_with_id' => $userToShareWith->id,
        'permission' => SharePermissionType::WRITE,
    ]);
    $groupShare = $sharedFile->shares()->create([
        'owner_id' => $user->id,
        'group_id' => $group->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    $data = [
        'userShares' => [
            [
                'internal_user_id' => $userToShareWith->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
        'groupShares' => [
            [
                'group_id' => $group->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
    ];

    $this->actingAs($user)
        ->post(route('files.shares.upsert', $sharedFile), $data)
        ->assertRedirect();

    $this->assertDatabaseCount('shares', 2);
    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'shared_with_id' => $userToShareWith->id,
        'permission' => SharePermissionType::READ,
    ]);
    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);
});

it('should delete a share for a file', function () {
    $user = createAdmin();
    $anotherUser = createPartner();
    $thirdUser = createPartner();

    $sharedFile = File::factory()
        ->for($user, 'owner')
        ->create([
            'folder_id' => $user->getRootFolder()->id,
        ]);

    $existingShare = $sharedFile->shares()->create([
        'owner_id' => $user->id,
        'shared_with_id' => $thirdUser->id,
        'permission' => SharePermissionType::READ,
    ]);
    $this->assertDatabaseCount('shares', 1);

    $data = [
        'userShares' => [
            [
                'internal_user_id' => $anotherUser->id,
                'permission' => SharePermissionType::READ->value,
            ],
            [
                'internal_user_id' => $thirdUser->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
    ];

    $this->actingAs($anotherUser)
        ->post(route('files.shares.upsert', $sharedFile), $data)
        ->assertForbidden();

    $this->actingAs($user)
        ->post(route('files.shares.upsert', $sharedFile), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'shared_with_id' => $anotherUser->id,
        'permission' => SharePermissionType::READ,
    ]);

    $this->assertDatabaseCount('shares', 2);
});

it('should create a share for a file for an external user', function () {
    $admin = createAdmin();
    $anotherUser = createStaff();
    $externalUserMail = fake()->safeEmail;
    $sharedFile = File::factory()
        ->for($admin, 'owner')
        ->create([
            'folder_id' => $admin->getRootFolder()->id,
        ]);

    $data = [
        'userShares' => [
            [
                'internal_user_id' => null,
                'external_email' => $externalUserMail,
                'permission' => SharePermissionType::READ->value,
            ],
            [
                'internal_user_id' => $anotherUser->id,
                'external_email' => $anotherUser->email,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
    ];

    $this->actingAs($admin)
        ->post(route('files.shares.upsert', $sharedFile), $data)
        ->assertRedirect();

    $externalUser = ExternalUser::firstWhere('email', $externalUserMail);

    expect($externalUser)->toBeInstanceOf(ExternalUser::class)
        ->and($externalUser->email)->toBe($externalUserMail)
        ->and($externalUser->token)->not->toBeNull();

    $this->assertDatabaseCount('external_users', 1);
    $this->assertDatabaseCount('shares', 2);
    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'external_user_id' => ExternalUser::where('email', $externalUserMail)
            ->first()
            ->id,
        'permission' => SharePermissionType::READ,
    ]);
});

it('should create a share for additional external users', function () {
    $admin = createAdmin();
    $anotherUser = createStaff();
    $externalUserMail = fake()->safeEmail;
    $additionalExternalUserMail = fake()->safeEmail;
    $sharedFile = File::factory()
        ->for($admin, 'owner')
        ->create([
            'folder_id' => $admin->getRootFolder()->id,
        ]);
    $shareForAnotherUser = $sharedFile->shares()->create([
        'owner_id' => $admin->id,
        'shared_with_id' => $anotherUser->id,
        'permission' => SharePermissionType::READ,
    ]);

    $shareForExternalUser = $sharedFile->shares()->create([
        'owner_id' => $admin->id,
        'external_user_id' => ExternalUser::factory()->create([
            'email' => $externalUserMail,
        ])->id,
        'permission' => SharePermissionType::READ,
    ]);

    $data = [
        'userShares' => [
            [
                'internal_user_id' => null,
                'external_email' => $externalUserMail,
                'permission' => SharePermissionType::READ->value,
            ],
            [
                'internal_user_id' => $anotherUser->id,
                'external_email' => $anotherUser->email,
                'permission' => SharePermissionType::READ->value,
            ],
            [
                'internal_user_id' => null,
                'external_email' => $additionalExternalUserMail,
                'permission' => SharePermissionType::READ->value,
            ],
        ],
    ];

    $this->actingAs($admin)
        ->post(route('files.shares.upsert', $sharedFile), $data)
        ->assertRedirect();

    $this->assertDatabaseCount('external_users', 2);
    $this->assertDatabaseCount('shares', 3);
    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'external_user_id' => ExternalUser::where('email', $externalUserMail)
            ->first()
            ->id,
        'permission' => SharePermissionType::READ,
    ]);
});

it('should send an email to an external user when sharing a file', function () {
    $admin = createAdmin();
    $externalUserMail = fake()->safeEmail;
    $sharedFile = File::factory()
        ->for($admin, 'owner')
        ->create([
            'folder_id' => $admin->getRootFolder()->id,
        ]);

    $data = [
        'userShares' => [
            [
                'internal_user_id' => null,
                'external_email' => $externalUserMail,
                'permission' => SharePermissionType::READ->value,
            ],
        ],
    ];

    Mail::fake();
    $this->actingAs($admin)
        ->post(route('files.shares.upsert', $sharedFile), $data)
        ->assertRedirect();

    Mail::assertQueued(function (FileSharedExternalMail $mail) use ($externalUserMail) {
        return $mail->hasTo($externalUserMail);
    });
});
