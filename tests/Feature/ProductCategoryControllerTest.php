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

it('should create product category', function () {
    $user = User::factory()->create();
    $data = [
        'name' => 'Test Category',
    ];

    $this->actingAs($user)
        ->post(route('product-categories.store', $data))
        ->assertRedirect();

    $this->assertDatabaseHas('product_categories', [
        'name' => $data['name'],
    ]);
});

it('should update product category', function () {
    $user = User::factory()->create();
    $productCategory = ProductCategory::factory()->create();
    $data = [
        'name' => 'Test Category',
    ];

    $this->actingAs($user)
        ->put(route('product-categories.update', $productCategory->id), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('product_categories', [
        'name' => $data['name'],
    ]);
});

it('should delete product category', function () {
    $user = User::factory()->create();
    $productCategory = ProductCategory::factory()->create();

    $this->actingAs($user)
        ->delete(route('product-categories.destroy', $productCategory))
        ->assertRedirect();

    $this->assertModelMissing($productCategory);
});
