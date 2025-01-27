<?php

use App\Models\Group;
use App\Models\User;
use Database\Seeders\FolderSeeder;
use Database\Seeders\OrganizationSeeder;
use Illuminate\Support\Facades\Mail;

use function Pest\Laravel\seed;

it('should list users', function () {
    $user = User::factory()->create();
    $users = User::factory(5)->create();

    $this->actingAs($user)
        ->getJson(route('users.index'))
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'organization_id',
                    'name',
                    'email',
                    'created_at',
                    'gdpr_accepted_at',
                ],
            ],
        ])
        ->assertJsonCount(6, 'data');
});

it('can create a user', function () {
    seed([OrganizationSeeder::class, FolderSeeder::class]);

    Mail::fake();
    $admin = createAdmin();
    $partner = createPartner();
    $group = Group::factory()->create();

    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'organization_id' => null,
        'groupIds' => [$group->id],
        'role' => 'admin',
    ];

    $this->actingAs($partner)
        ->post(route('users.store'), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('users.store'), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('users', [
        'name' => $data['name'],
        'email' => $data['email'],
    ]);

    $this->assertDatabaseHas('group_user', [
        'user_id' => User::where('email', $data['email'])->first()->id,
        'group_id' => $group->id,
    ]);

    expect(User::where('email', $data['email'])
        ->first()
        ->hasRole('admin'))
        ->toBeTrue();
});

it('can update a user', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $userToUpdate = createStaff();
    $group = Group::factory()->create();

    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'organization_id' => null,
        'groupIds' => [$group->id],
        'role' => 'admin',
    ];

    $this->actingAs($partner)
        ->put(route('users.update', $userToUpdate), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->put(route('users.update', $userToUpdate), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('users', [
        'name' => $data['name'],
        'email' => $data['email'],
        'organization_id' => null,
    ]);

    $this->assertDatabaseHas('group_user', [
        'user_id' => $userToUpdate->id,
        'group_id' => $group->id,
    ]);
    expect($userToUpdate->fresh()->hasRole('admin'))->toBeTrue();
});

it('can delete a user', function () {
    $user = createAdmin();
    $partner = createPartner();
    $userToDelete = User::factory()->create();

    $this->actingAs($partner)
        ->delete(route('users.destroy', $userToDelete))
        ->assertForbidden();

    $this->actingAs($user)
        ->delete(route('users.destroy', $userToDelete))
        ->assertRedirect();

    $this->assertSoftDeleted($userToDelete);
});
