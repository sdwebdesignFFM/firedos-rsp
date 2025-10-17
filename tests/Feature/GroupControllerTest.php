<?php

use App\Models\Group;
use App\Models\User;

it('should list groups', function () {
    $groups = Group::factory(5)->create();
    $admin = createAdmin();

    $this->actingAs($admin)
        ->getJson(route('groups.index'))
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'users_count',
                    'users' => [
                        '*' => [
                            'id',
                            'name',
                            'email',
                        ],
                    ],
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
});

it('can create a group', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $users = User::factory(5)->create();

    $data = [
        'name' => 'Group Name',
        'userIds' => $users->pluck('id')->toArray(),
    ];

    $this->actingAs($partner)
        ->post(route('groups.store'), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('groups.store'), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('groups', [
        'name' => $data['name'],
    ]);

    $group = Group::where('name', $data['name'])->first();

    $this->assertDatabaseCount('group_user', 5);
    $this->assertEquals($users->pluck('id')->toArray(), $group->users->pluck('id')->toArray());
});

it('can update a group', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $group = Group::factory()
        ->hasAttached(User::factory(5))
        ->create();

    $users = User::factory(5)->create();

    $data = [
        'name' => 'Updated Group Name',
        'userIds' => [
            ...$group->users->pluck('id')->toArray(),
            ...$users->pluck('id')->toArray(),
        ],
    ];

    $this->actingAs($partner)
        ->put(route('groups.update', $group), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->put(route('groups.update', $group), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('groups', [
        'id' => $group->id,
        'name' => $data['name'],
    ]);

    $this->assertDatabaseCount('group_user', 10);
});

it('can delete a group', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $group = Group::factory()
        ->hasAttached(User::factory(5))
        ->create();

    $this->actingAs($partner)
        ->delete(route('groups.destroy', $group))
        ->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('groups.destroy', $group))
        ->assertRedirect();

    $this->assertDatabaseMissing('groups', [
        'id' => $group->id,
    ]);

    $this->assertDatabaseCount('group_user', 0);
});
