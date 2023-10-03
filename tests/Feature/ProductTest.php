<?php

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

it('should store a product price in cents', function () {
    $product = Product::factory()->create([
        'price' => 10.50,
    ]);

    expect(DB::table('products')->first()->price)->toBe(1050);
    expect($product->price)->toBe(10.50);
});

it('has a featured product image', function () {
    Storage::fake();
    $file = UploadedFile::fake()->image('product.jpg');
    $product = Product::factory()->create();
    $product->addMedia($file)->toMediaCollection('featured');

    expect($product->getFirstMedia('featured'))
        ->toBeInstanceOf(Media::class);
});

it('has a gallery of other product images', function () {
    Storage::fake();
    $file = UploadedFile::fake()->image('product.jpg');
    $product = Product::factory()->create();
    $product->addMedia($file)->toMediaCollection('gallery');

    expect($product->getFirstMedia('gallery'))
        ->toBeInstanceOf(Media::class);
});

it('belongs to a product category', function () {
    $product = Product::factory()->create();
    $product->productCategories()->create([
        'name' => 'Category',
    ]);

    expect($product->productCategories->first()->name)->toBe('Category');
});
