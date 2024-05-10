<?php

use App\Models\File;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

it('should set the product to unpublished after a file is deleted', function () {
    $product = Product::factory()->create([
        'file_id' => File::factory()->create()->id,
        'published_at' => now(),
    ]);

    Storage::fake('do');
    $product->file->delete();

    $product->refresh();

    expect($product)
        ->published_at->toBeNull()
        ->file_id->toBeNull();
});
