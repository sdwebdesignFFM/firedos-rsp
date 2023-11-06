<?php

use App\Models\ProductCategory;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

it('should list all product categories', function () {
    $user = User::factory()->create();
    $productCategories = ProductCategory::factory(3)->create();

    $this->actingAs($user)
        ->get(route('product-categories.index'))
        ->assertOk();
})->todo();
