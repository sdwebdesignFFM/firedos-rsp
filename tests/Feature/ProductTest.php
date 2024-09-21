<?php

use App\Models\ERPProduct;
use App\Models\File;
use App\Models\Product;
use App\Models\User;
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

it('has belongs to a file', function () {
    $product = Product::factory()->create();
    $file = File::factory()->create([
        'name' => 'File',
    ]);
    $product->file()->associate($file)->save();

    expect($product->file->name)->toBe('File');
});

it('belongs to a ERPProduct', function () {
    $erpProduct = ERPProduct::factory()->create();
    $product = Product::factory()->create([
        'erp_id' => $erpProduct->MATERIAL,
    ]);

    expect($product->erpProduct)->toBeInstanceOf(ERPProduct::class);
});

it('should be published', function () {
    $product = Product::factory()->create();

    $product->publish();

    expect($product->published_at)->toBeInstanceOf(\Carbon\Carbon::class);
});

it('should be unpublished', function () {
    $product = Product::factory()->create([
        'published_at' => now(),
    ]);

    $product->unpublish();

    expect($product->published_at)->toBeNull();
});

it('should generate a digital product download link', function () {
    $product = Product::factory()->create([
        'file_id' => File::factory()->create()->id,
    ]);

    expect($product->digitalProductDownloadLink)
        ->not->toBeNull()
        ->toBeString();
});
