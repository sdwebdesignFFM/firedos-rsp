<?php

use App\Models\Enums\SurveyResponseStatus;
use App\Models\Group;
use App\Models\Survey;
use App\Models\SurveyUserResponse;
use App\Models\User;

it('returns active survey for targeted user', function () {
    $user = createPartner();
    $survey = Survey::factory()->active()->create();

    // Target user directly
    $survey->targetUsers()->attach($user);

    $this->actingAs($user)
        ->getJson(route('surveys.active'))
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'title',
                'description',
                'forms_url',
                'user_greeting',
            ],
        ]);
});

it('returns null when no active survey exists', function () {
    $user = createPartner();

    $this->actingAs($user)
        ->getJson(route('surveys.active'))
        ->assertOk()
        ->assertJson(['data' => null]);
});

it('returns null when user is not targeted', function () {
    $user = createPartner();
    Survey::factory()->active()->create(); // Not targeted

    $this->actingAs($user)
        ->getJson(route('surveys.active'))
        ->assertOk()
        ->assertJson(['data' => null]);
});

it('targets user via group membership', function () {
    $group = Group::factory()->create();
    $user = createPartner();
    $user->groups()->attach($group);

    $survey = Survey::factory()->active()->create();
    $survey->targetGroups()->attach($group);

    $this->actingAs($user)
        ->getJson(route('surveys.active'))
        ->assertOk()
        ->assertJsonPath('data.id', $survey->id);
});

it('can mark survey as participated', function () {
    $user = createPartner();
    $survey = Survey::factory()->active()->create();
    $survey->targetUsers()->attach($user);

    $this->actingAs($user)
        ->postJson(route('surveys.respond', $survey), ['action' => 'participated'])
        ->assertOk()
        ->assertJson(['status' => 'participated']);

    $this->assertDatabaseHas('survey_user_responses', [
        'survey_id' => $survey->id,
        'user_id' => $user->id,
        'status' => SurveyResponseStatus::Participated->value,
    ]);
});

it('can decline survey', function () {
    $user = createPartner();
    $survey = Survey::factory()->active()->create();
    $survey->targetUsers()->attach($user);

    $this->actingAs($user)
        ->postJson(route('surveys.respond', $survey), ['action' => 'decline'])
        ->assertOk()
        ->assertJson(['status' => 'declined']);

    $this->assertDatabaseHas('survey_user_responses', [
        'survey_id' => $survey->id,
        'user_id' => $user->id,
        'status' => SurveyResponseStatus::Declined->value,
    ]);
});

it('can set remind later', function () {
    $user = createPartner();
    $survey = Survey::factory()->active()->create();
    $survey->targetUsers()->attach($user);

    $this->actingAs($user)
        ->postJson(route('surveys.respond', $survey), ['action' => 'remind_later'])
        ->assertOk()
        ->assertJson(['status' => 'remind_later']);

    $response = SurveyUserResponse::where('survey_id', $survey->id)
        ->where('user_id', $user->id)
        ->first();

    expect($response->status)->toBe(SurveyResponseStatus::RemindLater);
    expect($response->display_count)->toBe(1);
    expect($response->remind_at)->not->toBeNull();
});

it('does not show survey after user declined', function () {
    $user = createPartner();
    $survey = Survey::factory()->active()->create();
    $survey->targetUsers()->attach($user);

    SurveyUserResponse::create([
        'survey_id' => $survey->id,
        'user_id' => $user->id,
        'status' => SurveyResponseStatus::Declined,
    ]);

    $this->actingAs($user)
        ->getJson(route('surveys.active'))
        ->assertOk()
        ->assertJson(['data' => null]);
});

it('does not show survey after max displays reached', function () {
    $user = createPartner();
    $survey = Survey::factory()->active()->create(['max_displays' => 3]);
    $survey->targetUsers()->attach($user);

    SurveyUserResponse::create([
        'survey_id' => $survey->id,
        'user_id' => $user->id,
        'status' => SurveyResponseStatus::RemindLater,
        'display_count' => 3,
        'remind_at' => now()->subHour(),
    ]);

    $this->actingAs($user)
        ->getJson(route('surveys.active'))
        ->assertOk()
        ->assertJson(['data' => null]);
});

it('shows survey again after remind time passed', function () {
    $user = createPartner();
    $survey = Survey::factory()->active()->create(['max_displays' => 3]);
    $survey->targetUsers()->attach($user);

    SurveyUserResponse::create([
        'survey_id' => $survey->id,
        'user_id' => $user->id,
        'status' => SurveyResponseStatus::RemindLater,
        'display_count' => 1,
        'remind_at' => now()->subHour(),
    ]);

    $this->actingAs($user)
        ->getJson(route('surveys.active'))
        ->assertOk()
        ->assertJsonPath('data.id', $survey->id);
});
