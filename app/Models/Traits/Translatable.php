<?php

namespace App\Models\Traits;

use App\Actions\Translate;
use App\Models\Enums\LocaleType;
use App\Models\Translation;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait Translatable
{
    protected static function bootTranslatable()
    {
        static::created(function ($model) {
            $model->translateFields();
        });

        static::updated(function ($model) {
            $model->translateFields();
        });

        static::deleted(function ($model) {
            $model->translations()->delete();
        });
    }

    public function translations(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    public function translateFields(): void
    {
        $availableLocales = $this->getAvailableLocales();

        foreach ($availableLocales as $locale) {
            foreach ($this->translatableFields as $field) {
                $translatedContent = Translate::run($this->$field, $locale);
                $this->saveTranslation($field, $translatedContent, $locale);
            }
        }
    }

    public function saveTranslation(string $field, string $translatedContent, string $locale): void
    {
        $this->translations()->firstOrCreate([
            'locale' => $locale,
            'field' => $field,
        ], [
            'content' => $translatedContent,
        ]);
    }

    private function getAvailableLocales(): array
    {
        return LocaleType::values();
    }
}
