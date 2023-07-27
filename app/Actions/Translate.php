<?php

namespace App\Actions;

use App\Models\Enums\LocaleType;
use App\Services\DeepLService;
use DeepL\TextResult;
use Lorisleiva\Actions\Concerns\AsAction;

class Translate
{
    use AsAction;

    protected DeepLService $service;

    public function __construct(DeepLService $service)
    {
        $this->service = $service;
    }

    public function handle(string | array $text, string $sourceLang, string $targetLang): TextResult | array
    {
        if ($targetLang === LocaleType::EN->value) {
            $targetLang = 'en-US';
        }

        return $this->service->translate($text, $sourceLang, $targetLang);
    }
}
