<?php

use App\Models\ERPProduct;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\TemporaryMedia;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;

it('can list products', function () {
    $user = User::factory()->create();
    $products = Product::factory(3)->create();

    $this->actingAs($user)
        ->get(route('products.index'))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Products/Index')
                ->has('products.data', 3)
                ->has('productCategories')
                ->has('activeOrder')
                ->where('products.data.0.id', $products->get(0)->id)
        );
});

it('can store a product', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $productCategories = ProductCategory::factory(2)->create();

    $temporaryFeaturedImage = TemporaryMedia::factory()->create();
    $temporaryFeaturedImage
        ->addMedia(UploadedFile::fake()->image('featured.jpg'))
        ->toMediaCollection('image');
    $temporaryGalleryImages = TemporaryMedia::factory(2)->create()->each(function ($temp) {
        $temp
            ->addMedia(UploadedFile::fake()->image('gallery-1.jpg'))
            ->toMediaCollection('image');
    });

    Storage::fake('do_public');
    $data = [
        'erp_id' => ERPProduct::factory()->create()->MATERIAL,
        'name' => 'Test Product',
        'categoryIds' => $productCategories->pluck('id')->toArray(),
        'description' => 'Test Description',
        'price' => 10.50,
        'quantity' => 10,
        'is_internal' => false,
        'is_digital' => false,
        'temporary_featured_image' => [
            'id' => $temporaryFeaturedImage->getFirstMedia('image')->id,
        ],
        'temporary_gallery_images' => [
            [
                'id' => $temporaryGalleryImages->get(0)->getFirstMedia('image')->id,
            ],
            [
                'id' => $temporaryGalleryImages->get(1)->getFirstMedia('image')->id,
            ],
        ],
    ];

    $this->actingAs($partner)
        ->post(route('products.store'), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('products.store'), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('products', [
        'name' => $data['name'],
        'is_internal' => $data['is_internal'],
    ]);

    $this->assertDatabaseHas('product_product_category', [
        'product_id' => Product::first()->id,
        'product_category_id' => $data['categoryIds'][0],
    ]);
    $this->assertDatabaseCount('product_product_category', 2);

    $this->assertDatabaseHas('media', [
        'model_id' => Product::first()->id,
        'model_type' => 'product',
        'collection_name' => 'featured',
    ]);

    $this->assertDatabaseHas('media', [
        'model_id' => Product::first()->id,
        'model_type' => 'product',
        'collection_name' => 'gallery',
    ]);
});

it('can show a product', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $this->actingAs($user)
        ->get(route('products.show', $product))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Products/Show')
                ->has('product')
                ->where('product.data.id', $product->id)
        );
});

it('can update a product', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $product = Product::factory()->create();
    $productCategories = ProductCategory::factory(2)->create();

    $featuredImage = UploadedFile::fake()->image('featured.jpg');
    $galleryImages = [
        UploadedFile::fake()->image('gallery-1.jpg'),
        UploadedFile::fake()->image('gallery-2.jpg'),
    ];
    $product->addMedia($featuredImage)->toMediaCollection('featured');
    $product->addMedia($galleryImages[0])->toMediaCollection('gallery');
    $product->addMedia($galleryImages[1])->toMediaCollection('gallery');

    expect($product->fresh()->getMedia('featured')->count())->toBe(1);
    expect($product->fresh()->getMedia('gallery')->count())->toBe(2);

    // Swap the featured image
    $temporaryFeaturedImage = TemporaryMedia::factory()->create();
    $temporaryFeaturedImage
        ->addMedia(UploadedFile::fake()->image('featured-2.jpg'))
        ->toMediaCollection('image');

    // Remove the first gallery image
    $removedGalleryImage = $product->getMedia('gallery')->first();

    // Add a new gallery image
    $temporaryGalleryImage = TemporaryMedia::factory()->create();
    $temporaryGalleryImage
        ->addMedia(UploadedFile::fake()->image('gallery-3.jpg'))
        ->toMediaCollection('image');

    $data = [
        'name' => 'Test Product',
        'categoryIds' => $productCategories->pluck('id')->toArray(),
        'description' => 'Test Description',
        'is_digital' => false,
        'is_internal' => false,
        'price' => 10.50,
        'quantity' => 10,
        'temporary_featured_image' => [
            'id' => $temporaryFeaturedImage->getFirstMedia('image')->id,
        ],
        'temporary_gallery_images' => [$temporaryGalleryImage->getFirstMedia('image')],
        'removed_image_ids' => [$removedGalleryImage->id],
    ];

    $this->actingAs($partner)
        ->put(route('products.update', $product), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->put(route('products.update', $product), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => $data['name'],
    ]);

    $this->assertDatabaseHas('product_product_category', [
        'product_id' => $product->id,
        'product_category_id' => $data['categoryIds'][0],
    ]);
    $this->assertDatabaseCount('product_product_category', 2);

    expect($product->fresh()->getMedia('featured')->first()->file_name)
        ->toBe('featured-2.jpg');
    expect($product->fresh()->getMedia('gallery')->count())->toBe(2);
    $galleryImages = $product->fresh()->getMedia('gallery')->pluck('file_name');
    expect($galleryImages)->not->toContain($removedGalleryImage->file_name);
});

it('can delete a product', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $product = Product::factory()->create();

    $this->actingAs($partner)
        ->delete(route('products.destroy', $product))
        ->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('products.destroy', $product))
        ->assertRedirect();
});
