<?php

use App\Models\Group;
use App\Models\Organization;
use App\Models\Survey;
use App\Models\User;

it('can list surveys as admin', function () {
    $admin = createAdmin();
    Survey::factory(3)->create();

    $this->actingAs($admin)
        ->getJson(route('surveys.index'))
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'description',
                    'forms_url',
                    'starts_at',
                    'ends_at',
                    'max_displays',
                    'is_active',
                    'is_currently_active',
                    'created_at',
                ],
            ],
        ]);
});

it('cannot list surveys as partner', function () {
    $partner = createPartner();

    $this->actingAs($partner)
        ->getJson(route('surveys.index'))
        ->assertForbidden();
});

it('can create a survey as admin', function () {
    $admin = createAdmin();
    $users = User::factory(3)->create();
    $group = Group::factory()->create();
    $organization = Organization::factory()->create();

    $data = [
        'title' => 'Customer Satisfaction Survey',
        'description' => 'Please help us improve our service',
        'forms_url' => 'https://forms.office.com/r/ABC123',
        'starts_at' => now()->toISOString(),
        'ends_at' => now()->addWeek()->toISOString(),
        'max_displays' => 5,
        'is_active' => true,
        'user_ids' => $users->pluck('id')->toArray(),
        'group_ids' => [$group->id],
        'organization_ids' => [$organization->id],
    ];

    $this->actingAs($admin)
        ->postJson(route('surveys.store'), $data)
        ->assertCreated()
        ->assertJsonStructure([
            'data' => [
                'id',
                'title',
                'description',
                'forms_url',
            ],
        ]);

    $this->assertDatabaseHas('surveys', [
        'title' => $data['title'],
        'forms_url' => $data['forms_url'],
    ]);

    $survey = Survey::where('title', $data['title'])->first();

    expect($survey->targetUsers)->toHaveCount(3);
    expect($survey->targetGroups)->toHaveCount(1);
    expect($survey->targetOrganizations)->toHaveCount(1);
});

it('cannot create a survey as partner', function () {
    $partner = createPartner();

    $data = [
        'title' => 'Survey Title',
        'forms_url' => 'https://forms.office.com/r/ABC123',
        'starts_at' => now()->toISOString(),
        'ends_at' => now()->addWeek()->toISOString(),
    ];

    $this->actingAs($partner)
        ->postJson(route('surveys.store'), $data)
        ->assertForbidden();
});

it('can update a survey as admin', function () {
    $admin = createAdmin();
    $survey = Survey::factory()->create();

    $data = [
        'title' => 'Updated Survey Title',
        'is_active' => false,
    ];

    $this->actingAs($admin)
        ->putJson(route('surveys.update', $survey), $data)
        ->assertOk();

    $this->assertDatabaseHas('surveys', [
        'id' => $survey->id,
        'title' => 'Updated Survey Title',
        'is_active' => false,
    ]);
});

it('can delete a survey as admin', function () {
    $admin = createAdmin();
    $survey = Survey::factory()->create();

    $this->actingAs($admin)
        ->deleteJson(route('surveys.destroy', $survey))
        ->assertOk();

    $this->assertSoftDeleted('surveys', [
        'id' => $survey->id,
    ]);
});

it('validates required fields when creating survey', function () {
    $admin = createAdmin();

    $this->actingAs($admin)
        ->postJson(route('surveys.store'), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'forms_url', 'starts_at', 'ends_at']);
});

it('validates end date is after start date', function () {
    $admin = createAdmin();

    $data = [
        'title' => 'Survey',
        'forms_url' => 'https://forms.office.com/r/ABC123',
        'starts_at' => now()->addWeek()->toISOString(),
        'ends_at' => now()->toISOString(), // Before start
    ];

    $this->actingAs($admin)
        ->postJson(route('surveys.store'), $data)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['ends_at']);
});
