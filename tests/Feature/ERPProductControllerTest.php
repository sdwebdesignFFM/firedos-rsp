<?php

use App\Models\ERPProduct;

it('should list erp products', function () {
    $partner = createPartner();
    $admin = createAdmin();
    $erpProduct = ERPProduct::factory()->create();

    $this->getJson(route('erp.products.index'))
        ->assertUnauthorized();

    $this->actingAs($partner)
        ->getJson(route('erp.products.index'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->getJson(route('erp.products.index'))
        ->assertJsonCount(1)
        ->assertOk();
});

// it('should list erp products which are not linked to products', function () {
//     $erpProduct = ERPProduct::factory()->create();
//     $product = Product::factory()->create([
//         'erp_id' => $erpProduct->MATERIAL,
//     ]);

//     $response = $this->getJson('/erp/products');

//     $response->assertJsonMissing([
//         'erp_id' => $erpProduct->MATERIAL,
//     ]);
// });
