<?php

it('should list organizations', function () {
    $user = createAdmin();

    $this->actingAs($user)
        ->getJson(route('organizations.index'))
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
});
