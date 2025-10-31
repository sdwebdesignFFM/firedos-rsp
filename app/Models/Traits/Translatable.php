<?php

namespace App\Models\Traits;

use App\Actions\Translate;
use App\Models\Enums\LocaleType;
use App\Models\Translation;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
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
        abort_if(! isset($this->locale), 500, 'The model must have a locale attribute');

        $availableLocales = $this->getAvailableLocales();

        foreach ($availableLocales as $locale) {
            if ($locale === $this->locale) {
                continue;
            }

            foreach ($this->translatableFields as $field) {
                $translationResults = Translate::run(
                    text: $this->$field,
                    sourceLang: $this->locale->value,
                    targetLang: $locale->value,
                );

                $this->saveTranslation($field, $translationResults->text, $locale);
            }
        }
    }

    public function saveTranslation(string $field, string $translatedContent, LocaleType $locale): void
    {
        $this->translations()->updateOrCreate([
            'locale' => $locale,
            'field' => $field,
        ], [
            'content' => $translatedContent,
        ]);
    }

    private function getAvailableLocales(): array
    {
        return User::query()->pluck('locale')->unique()->toArray();
    }

    public function scopeWithTranslationsForUser(Builder $query, $locale = null)
    {
        $query->with(['translations' => fn ($query) => $query->where('locale', $locale ?? auth()->user()->locale)]);
    }
}
