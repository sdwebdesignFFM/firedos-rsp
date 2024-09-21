<?php

use App\Actions\Translate;
use App\Models\Enums\LocaleType;
use App\Models\StickyNote;
use App\Models\Translation;
use App\Models\User;
use DeepL\TextResult;

it('saves the locale of the original in the translatable model', function () {
    $englishUser = User::factory()->create(['locale' => LocaleType::EN]);
    $spanishUser = User::factory()->create(['locale' => LocaleType::ES]);

    $stickyNote = StickyNote::factory()->for($englishUser)->create([
        'title' => 'My Sticky Note',
        'body' => 'My Sticky Note Body',
        'locale' => $englishUser->locale,
    ]);

    $translations = Translation::where('translatable_id', $stickyNote->id)
        ->where('translatable_type', 'sticky_note')
        ->get();

    // One for the title and one for the body in English
    expect($translations)->toHaveCount(2);
    expect($stickyNote->locale)->toBe(LocaleType::EN);
});

it('saves translations when a model is created', function () {
    $user = User::factory()->create(['locale' => LocaleType::EN]);
    $stickyNote = StickyNote::factory()->for($user)->create([
        'title' => 'My Sticky Note',
        'body' => 'My Sticky Note Body',
        'locale' => LocaleType::DE,
    ]);

    $translations = Translation::where('translatable_id', $stickyNote->id)
        ->where('translatable_type', 'sticky_note')
        ->get();

    // One for the title and one for the body
    expect($translations)->toHaveCount(2);
});

it('updates translations when a model is updated', function () {
    $user = User::factory()->create(['locale' => LocaleType::EN]);
    $stickyNote = StickyNote::factory()->for($user)->create([
        'created_at' => now()->subDay(),
        'updated_at' => now()->subDay(),
        'locale' => LocaleType::DE,
    ]);

    expect(Translation::query()->where('field', 'title')->first()->content)->toBe('::translated text::');

    // Reset the fake translations
    Translate::clearFake();
    Translate::allowToRun()->andReturn(new TextResult(
        text: '::new translated text::',
        detectedSourceLang: 'en',
        billedCharacters: 100
    ));

    $stickyNote->update(['title' => 'New Name']);

    $translations = Translation::query()->where('translatable_id', $stickyNote->id)
        ->where('translatable_type', 'sticky_note')
        ->get();

    expect($translations)->toHaveCount(2);
    expect($translations->where('field', 'title')->first()->content)->toBe('::new translated text::');
});

it('deletes translations when a model is deleted', function () {
    $stickyNote = StickyNote::factory()->create();

    $stickyNote->delete();

    $translations = Translation::where('translatable_id', $stickyNote->id)
        ->where('translatable_type', StickyNote::class)
        ->get();

    expect($translations)->toBeEmpty();
});

it('should scope for a users locale', function () {
    $spanishUser = User::factory()->create(['locale' => LocaleType::ES]);
    $user = User::factory()->create(['locale' => LocaleType::EN]);
    $stickyNote = StickyNote::factory()->create([
        'locale' => LocaleType::DE,
    ]);

    $this->actingAs($user);

    expect(StickyNote::query()->withTranslationsForUser()->first()
        ->translations->first())
        ->content->toBe('::translated text::')
        ->locale->toBe(LocaleType::EN);
    expect(StickyNote::query()->withTranslationsForUser()->first()
        ->translations)->toHaveCount(2);
});

// it('should create another translation for a model if a new locale is available', function () {
//     $userWithEnglishLocale = User::factory()->create(['locale' => LocaleType::en_US]);

//     $stickyNote = StickyNote::factory()
//         ->for($userWithEnglishLocale)
//         ->create([
//             'title' => 'My Sticky Note',
//             'body' => 'My Sticky Note Body',
//         ]);

//     $translations = Translation::where('translatable_id', $stickyNote->id)
//         ->where('translatable_type', 'sticky_note')
//         ->get();

//     // One for the title and one for the body
//     expect($translations)->toHaveCount(2);

//     $userWithGermanLocale = User::factory()->create(['locale' => LocaleType::de_DE]);

//     $translations = Translation::where('translatable_id', $stickyNote->id)
//         ->where('translatable_type', 'sticky_note')
//         ->get();

//     // One for the title and one for the body
//     expect($translations)->toHaveCount(4);
// });
