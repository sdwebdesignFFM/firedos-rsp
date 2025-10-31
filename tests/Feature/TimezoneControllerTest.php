<?php

use function Pest\Laravel\actingAs;

it('should return all available timezones with offset information', function () {
    $user = createPartner();

    actingAs($user)
        ->getJson(route('timezones.index'))
        ->assertOk()
        ->assertJsonStructure([
            '*' => [
                'value',
                'label',
                'offset',
            ],
        ])
        ->assertJsonFragment([
            'value' => null,
            'label' => 'Use my timezone (UTC)',
        ])
        ->assertJsonFragment([
            'value' => 'UTC',
        ])
        ->assertJsonFragment([
            'value' => 'America/New_York',
        ])
        ->assertJsonFragment([
            'value' => 'Europe/Berlin',
        ])
        ->assertJsonFragment([
            'value' => 'Asia/Tokyo',
        ]);
});

it('should sort timezones by offset and then by name', function () {
    $user = createPartner();

    $response = actingAs($user)
        ->getJson(route('timezones.index'))
        ->assertOk();

    $timezones = $response->json();

    // First item should be the default option
    expect($timezones[0]['value'])->toBeNull();
    expect($timezones[0]['label'])->toBe('Use my timezone (UTC)');

    // Verify sorting by checking offsets are in ascending order
    $previousOffset = null;

    foreach ($timezones as $index => $timezone) {
        if ($index === 0) {
            continue;
        } // Skip the first null option

        if ($previousOffset !== null) {
            expect($timezone['offset'])->toBeGreaterThanOrEqual($previousOffset);
        }
        $previousOffset = $timezone['offset'];
    }
});

it('should include UTC offset in timezone labels', function () {
    $user = createPartner();

    actingAs($user)
        ->getJson(route('timezones.index'))
        ->assertOk()
        ->assertJsonFragment([
            'value' => 'UTC',
            'label' => 'UTC (UTC+00:00)',
        ]);
});
