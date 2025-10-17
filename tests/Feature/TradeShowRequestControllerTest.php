<?php

use App\Mail\TradeShowRequestCreatedMail;
use App\Models\Enums\TradeShowRequestMaterialType;
use App\Models\TradeShowRequestMaterial;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia;

it('should show the create page', function () {
    $partner = createPartner();
    $admin = createAdmin();

    $this->actingAs($partner)
        ->get(route('trade-show-request.create'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->get(route('trade-show-request.create'))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('TradeShowRequest/Create')
        );
});

it('should create a trade show request', function () {
    // $this->withoutExceptionHandling();
    $partner = createPartner();
    $admin = createAdmin();

    $exhibit = TradeShowRequestMaterial::factory()->create([
        'type' => TradeShowRequestMaterialType::EXHIBIT,
    ]);

    $data = [
        'trade_show_name' => 'Test Trade Show',
        'location' => 'Test Location',
        'starts_at' => now()->addDays(7)->format('Y-m-d'),
        'ends_at' => now()->addDays(10)->format('Y-m-d'),
        'exhibits' => [$exhibit->id],
        'tools' => [],
        'shipping_method' => 'air',
        'exhibitor_pass_names' => [['name' => 'Test Exhibitor Pass Name', 'email' => 'test@example.com']],
        'first_name' => 'Test First Name',
        'last_name' => 'Test Last Name',
        'email' => 'example@example.com',
        'banners' => [],
        'rollups' => [],
        'brochure_stand_needed' => false,
        'brochures' => [],
        'flyers' => [],
        'giveaways' => [],
        'data_sheet_stands_quantity' => 1,
        'additional_equipment' => '',
        'parking_tickets_quantity' => 1,
    ];

    config()->set('mail.marketing_email_address', 'hello@example.com');
    config()->set('mail.service_email_address', 'service@firedos.de');
    Mail::fake();

    $this->actingAs($partner)
        ->post(route('trade-show-request.store'), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('trade-show-request.store'), $data)
        ->assertRedirect();

    Mail::assertQueued(TradeShowRequestCreatedMail::class, function ($mail) {
        return $mail->hasTo(config('mail.marketing_email_address'));
    });

    Mail::assertQueuedCount(1);
    Mail::assertQueued(TradeShowRequestCreatedMail::class, function ($mail) {
        return $mail->hasTo(config('mail.marketing_email_address')) && $mail->hasTo(config('mail.service_email_address'));
    });
});
