<?php

namespace App\Services;

use DeepL\Translator;

class DeepLService
{
    protected Translator $translator;

    public function __construct(string $key)
    {
        $this->translator = new Translator($key);
    }

    public function translate(string | array $text, string $locale = 'en-US')
    {
        return $this->translator->translateText($text, null, $locale)->text;
    }
}
