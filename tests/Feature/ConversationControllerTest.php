<?php

use App\Models\User;
use Illuminate\Support\Facades\Event;

it('can create a conversation', function () {
    $user = User::factory()->create();
    $participants = User::factory(3)->create();


    Event::fake();
    $this->actingAs($user)
        ->postJson(
            route('conversations.store'),
            [
                'selectedParticipantIds' => [...$participants->pluck('id')->toArray(), $user->id],
                'message' => 'Hello',
            ]
        )->assertCreated()
        ->assertJsonStructure([
            'data' => [
                'id',
                'participants',
                'latestMessage',
                'messages',
                'created_at',
                'updated_at',
                'updated_at_human',
            ],
        ]);
});
