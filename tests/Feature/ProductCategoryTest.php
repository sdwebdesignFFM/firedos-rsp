<?php

use App\Models\ProductCategory;

it('belongs to many products', function () {
    $productCategory = ProductCategory::factory()->create();
    $productCategory->products()->create([
        'name' => 'Product',
        'price' => 10.50,
    ]);

    expect($productCategory->products->first()->name)->toBe('Product');
});

it('has a slug', function () {
    $productCategory = ProductCategory::factory()->create([
        'name' => 'Product Category',
    ]);

    expect($productCategory->slug)->toBe('product-category');
});

it('adds the id of the end of the slug if it already exists', function () {
    $productCategory = ProductCategory::factory()->create([
        'name' => 'Product Category',
    ]);

    $productCategory2 = ProductCategory::factory()->create([
        'name' => 'Product Category',
    ]);

    expect($productCategory2->slug)->toBe('product-category-1');
});
