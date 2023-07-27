<?php

namespace App\Services;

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
        return $this->translator->translateText($text, $sourceLang, $targetLang);
    }
}
