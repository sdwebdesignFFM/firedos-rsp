<?php

use App\Models\Invitee;
use App\Models\User;

it('belongs to a user', function () {
    $invitee = Invitee::factory()->create();

    expect($invitee->user)->toBeInstanceOf(User::class);
});
