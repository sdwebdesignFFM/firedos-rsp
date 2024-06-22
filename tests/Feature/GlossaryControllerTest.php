<?php

use App\Models\Glossary;
use App\Services\DeepLService;
use DeepL\GlossaryInfo;

it('should list all glossaries', function () {
    $glossaries = Glossary::factory(4)
        ->create();
    $partner = createPartner();
    $admin = createAdmin();
    $this->actingAs($partner)
        ->get(route('glossaries.index'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->get(route('glossaries.index'))
        ->assertOk()
        ->assertJsonCount(4, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'glossary_id',
                    'name',
                    'source_lang',
                    'target_lang',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
});

it('should create a new glossary with entries', function () {
    $service = Mockery::mock(DeepLService::class);
    $service->shouldReceive('createGlossary')
        ->andReturn(new GlossaryInfo(
            glossaryId: 'glossary-id',
            name: 'glossary-name',
            sourceLang: 'en',
            targetLang: 'es',
            ready: true,
            creationTime: now(),
            entryCount: 2,
        ));

    $this->app->instance(DeepLService::class, $service);

    $partner = createPartner();
    $admin = createAdmin();

    $data = [
        'source_lang' => 'en',
        'target_lang' => 'es',
        'entries' => [
            ['source' => 'Hello', 'target' => 'Hola'],
            ['source' => 'World', 'target' => 'Mundo'],
        ],
    ];

    $this->actingAs($partner)
        ->postJson(route('glossaries.store'), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->postJson(route('glossaries.store'), $data)
        ->assertRedirect();

    expect(Glossary::query()->firstWhere('glossary_id', 'glossary-id'))->not->toBeNull()
        ->entries->count()->toBe(2);
});

it('should not create a glossary as a duplicate', function () {
    Glossary::factory()
        ->create([
            'source_lang' => 'en',
            'target_lang' => 'es',
        ]);
    $admin = createAdmin();

    $data = [
        'source_lang' => 'en',
        'target_lang' => 'es',
        'entries' => [
            ['source' => 'Hello', 'target' => 'Hola'],
            ['source' => 'World', 'target' => 'Mundo'],
        ],
    ];

    $this->actingAs($admin)
        ->postJson(route('glossaries.store'), $data)
        ->assertInvalid('source_lang');
});

it('should show a glossary', function () {
})->todo();
it('should update a glossary', function () {
})->todo();
it('should delete a glossary', function () {
})->todo();
