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
