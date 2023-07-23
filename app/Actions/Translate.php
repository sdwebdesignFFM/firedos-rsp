<?php

namespace App\Actions;

use App\Services\DeepLService;
use Lorisleiva\Actions\Concerns\AsAction;

class Translate
{
    use AsAction;

    protected DeepLService $service;

    public function __construct(DeepLService $service)
    {
        $this->service = $service;
    }

    public function handle(string | array $text, string $locale = 'en-US')
    {
        return $this->service->translate($text, $locale);
    }
}
