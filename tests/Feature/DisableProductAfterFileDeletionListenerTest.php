<?php

use App\Models\File;
use App\Models\Product;

it('should set the product to unpublished after a file is deleted', function () {
    $product = Product::factory()->create([
        'file_id' => File::factory()->create()->id,
        'published_at' => now(),
    ]);

    $product->file->delete();

    $product->refresh();

    expect($product)
        ->published_at->toBeNull()
        ->file_id->toBeNull();
});
