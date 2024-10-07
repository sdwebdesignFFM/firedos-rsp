<?php

use App\Actions\CreateUser;
use App\Mail\NewUserWelcomeMail;
use App\Models\Enums\RoleType;
use App\Models\Folder;
use App\Models\Organization;
use Database\Seeders\FolderSeeder;
use Database\Seeders\OrganizationSeeder;
use Illuminate\Support\Facades\Mail;

use function Pest\Laravel\seed;

beforeEach(function () {
    seed([OrganizationSeeder::class, FolderSeeder::class]);
});

it('should create a new user as admin', function () {
    Mail::fake();
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => 'admin',
        'organization_id' => null,
    ];

    $user = CreateUser::run($data);

    $this->assertDatabaseHas('users', [
        'name' => $data['name'],
        'email' => $data['email'],
    ]);
    expect($user->hasRole('admin'))->toBeTrue();
    expect($user->organization->name)->toBe('FireDos');
});

it('should create a new user as staff', function () {
    Mail::fake();
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => 'staff',
        'organization_id' => null,
    ];

    $user = CreateUser::run($data);

    $this->assertDatabaseHas('users', [
        'name' => $data['name'],
        'email' => $data['email'],
    ]);
    expect($user->hasRole('staff'))->toBeTrue();
    expect($user->organization->name)->toBe('FireDos');
});

it('should create a new user as partner', function () {
    Mail::fake();
    $organization = Organization::factory()->create();
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => 'partner',
        'organization_id' => $organization->id,
    ];

    $user = CreateUser::run($data);

    $this->assertDatabaseHas('users', [
        'name' => $data['name'],
        'email' => $data['email'],
    ]);
    expect($user->organization_id)->not->toBeNull();
    expect($user->hasRole('partner'))->toBeTrue();
    expect($user->organization->name)->not->toBe('FireDos');
});

it('should notify the user for their new account', function () {
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => 'staff',
        'organization_id' => null,
    ];

    Mail::fake();

    $user = CreateUser::run($data);

    Mail::assertQueued(NewUserWelcomeMail::class, function ($mail) use ($user) {
        return $mail->hasTo($user->email);
    });
});

it('should encrypt the password', function () {
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => 'staff',
        'organization_id' => null,
    ];

    $user = CreateUser::run($data);

    // check if random password is hashed and starts with $2y$04$
    $this->assertStringStartsWith('$2y$04$', $user->password);
});

it('should create a share for the one drive folder for admin and staff', function () {
    $adminData = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => RoleType::ADMIN->value,
        'organization_id' => null,
    ];

    $staffData = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => RoleType::STAFF->value,
        'organization_id' => null,
    ];

    $partnerData = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => RoleType::PARTNER->value,
        'organization_id' => null,
    ];

    $admin = CreateUser::run($adminData);
    $staff = CreateUser::run($staffData);
    $partner = CreateUser::run($partnerData);

    $oneDriveFolder = Folder::getSyncedOneDriveFolder();
    $shares = $oneDriveFolder->shares()->get();

    expect($shares)->toHaveCount(2);
    expect($shares->firstWhere('shared_with_id', $admin->id)->exists())->toBeTrue();
    expect($shares->firstWhere('shared_with_id', $staff->id)->exists())->toBeTrue();
    expect($shares->firstWhere('shared_with_id', $partner->id))->toBeNull();
});
