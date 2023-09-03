<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia;

it('should display the admin center page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin-center.index'))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('AdminCenter/Index')
        );
});
