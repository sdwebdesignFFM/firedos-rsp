<?php

use App\Models\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('should list all processed orders', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $orders = Order::factory(5)->create([
        'status' => OrderStatus::PENDING,
    ]);

    $draftOrders = Order::factory(5)->create([
        'status' => OrderStatus::DRAFT,
    ]);

    $this->actingAs($partner)
        ->getJson(route('processed-orders.index'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->getJson(route('processed-orders.index'))
        ->assertOk()
        ->assertJsonCount(5, 'data');
});

it('should include product images in order details', function () {
    Storage::fake();
    $admin = createAdmin();

    $product = Product::factory()
        ->hasAttached(ProductCategory::factory())
        ->create();

    $file = UploadedFile::fake()->image('product.jpg');
    $product->addMedia($file)->toMediaCollection('featured');

    $order = Order::factory()->create([
        'status' => OrderStatus::PENDING,
    ]);

    OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
    ]);

    $response = $this->actingAs($admin)
        ->getJson(route('processed-orders.index'))
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'orderItems' => [
                        '*' => [
                            'product' => [
                                'featured_image' => [
                                    'id',
                                    'name',
                                    'original_url',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

    expect($response->json('data.0.orderItems.0.product.featured_image.original_url'))
        ->not->toBeNull();
});
