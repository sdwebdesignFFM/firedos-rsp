<?php

it('generate a uuid', function () {
    $user = createAdmin();

    $response = $this->actingAs($user)
        ->getJson(route('temporary-media-drafts.store'))
        ->assertJsonStructure([
            'draftId',
        ]);

    expect($response->json('draftId'))->toBeUuid();
});
