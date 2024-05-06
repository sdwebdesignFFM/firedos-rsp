<?php

namespace App\Services;

use App\Models\Glossary;
use DeepL\GlossaryEntries;
use DeepL\GlossaryInfo;
use DeepL\TextResult;
use DeepL\Translator;

class DeepLService
{
    protected Translator $translator;

    public function __construct(string $key)
    {
        $this->translator = new Translator($key);
    }

    public function translate(string | array $text, string $sourceLang, string $targetLang): TextResult | array
    {
        $glossary = Glossary::query()
            ->where([
                ['source_lang', '=', $sourceLang],
                ['target_lang', '=', $targetLang],
            ])->first();

        if ($glossary === null) {
            return $this->translator->translateText($text, $sourceLang, $targetLang);
        }

        return $this->translator->translateText($text, $sourceLang, $targetLang, [
            'glossary' => $glossary->glossary_id,
        ]);
    }

    public function createGlossary(
        string $name,
        string $sourceLang,
        string $targetLang,
        ?array $entries = null
    ): GlossaryInfo {
        $glossaries = Glossary::query()
            ->where([
                ['source_lang', '=', $sourceLang],
                ['target_lang', '=', $targetLang],
            ])->get();

        if ($glossaries->count() > 0) {
            throw new \InvalidArgumentException('Glossary already exists for the given languages');
        }

        if ($sourceLang === $targetLang) {
            throw new \InvalidArgumentException('Source and target languages must be different');
        }

        return $this->translator->createGlossary(
            name: $name,
            sourceLang: $sourceLang,
            targetLang: $targetLang,
            entries: GlossaryEntries::fromEntries($entries ?? [])
        );
    }

    public function getGlossary(string $glossaryId): GlossaryInfo
    {
        return $this->translator->getGlossary($glossaryId);
    }

    public function getGlossaryEntires(string $glossaryId): GlossaryEntries
    {
        return $this->translator->getGlossaryEntries($glossaryId);
    }

    public function getGlossaries(): array
    {
        return $this->translator->listGlossaries();
    }

    public function deleteGlossary(string $glossaryId)
    {
        $this->translator->deleteGlossary($glossaryId);
    }
}
