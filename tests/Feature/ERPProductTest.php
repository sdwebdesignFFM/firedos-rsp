<?php

use App\Models\ERPProduct;
use App\Models\Product;

it('has a product', function () {
    $erpProduct = ERPProduct::factory()->create();
    $product = Product::factory()->create([
        'erp_id' => $erpProduct->MATERIAL,
    ]);

    expect($erpProduct->product)->toBeInstanceOf(Product::class);
});
