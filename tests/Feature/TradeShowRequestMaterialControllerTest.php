<?php

use App\Http\Controllers\TradeShowRequestMaterialController;
use App\Models\Enums\TradeShowRequestMaterialType;
use App\Models\TradeShowRequestMaterial;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

covers(TradeShowRequestMaterialController::class);

it('should list all materials', function () {
    $admin = createAdmin();
    $materials = TradeShowRequestMaterial::factory(10)->create();

    actingAs($admin)
        ->getJson(route('trade-show-request-materials.index'))
        ->assertJsonCount(10, 'data')
        ->assertOk();
});

it('should create a material', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $data = [
        'name' => 'Test Material',
        'type' => TradeShowRequestMaterialType::EXHIBIT->value,
        'material_number' => '1234567890',
    ];

    actingAs($partner)
        ->post(route('trade-show-request-materials.store'), $data)
        ->assertForbidden();

    actingAs($admin)
        ->post(route('trade-show-request-materials.store'), $data)
        ->assertRedirect();

    assertDatabaseHas('trade_show_request_materials', $data);
});

it('should update a material', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $material = TradeShowRequestMaterial::factory()->create();

    $data = [
        'name' => 'Updated Material',
        'type' => TradeShowRequestMaterialType::BANNER->value,
        'material_number' => '0987654321',
    ];

    actingAs($partner)
        ->put(route('trade-show-request-materials.update', $material), $data)
        ->assertForbidden();

    actingAs($admin)
        ->put(route('trade-show-request-materials.update', $material), $data)
        ->assertRedirect();

    assertDatabaseHas('trade_show_request_materials', $data);
});

it('should delete a material', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $material = TradeShowRequestMaterial::factory()->create();

    actingAs($partner)
        ->delete(route('trade-show-request-materials.destroy', $material))
        ->assertForbidden();

    actingAs($admin)
        ->delete(route('trade-show-request-materials.destroy', $material))
        ->assertRedirect();

    assertDatabaseMissing('trade_show_request_materials', ['id' => $material->id]);
});
