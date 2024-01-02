<?php

use App\Models\Product;
use App\Models\ProductCategory;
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

    Storage::fake();
    $data = [
        'name' => 'Test Product',
        'categoryIds' => $productCategories->pluck('id')->toArray(),
        'description' => 'Test Description',
        'price' => 10.50,
        'quantity' => 10,
        'is_internal' => false,
        'is_digital' => false,
        'featured_image' => UploadedFile::fake()->image('featured.jpg'),
        'gallery_images' => [
            UploadedFile::fake()->image('gallery-1.jpg'),
            UploadedFile::fake()->image('gallery-2.jpg'),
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

    $data = [
        'name' => 'Test Product',
        'categoryIds' => $productCategories->pluck('id')->toArray(),
        'description' => 'Test Description',
        'is_digital' => false,
        'is_internal' => false,
        'price' => 10.50,
        'quantity' => 10,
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
