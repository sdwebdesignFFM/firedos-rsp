<?php

namespace Tests;

use App\Actions\Translate;
use DeepL\TextResult;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Config;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->mockDeepLTranslations();
        $this->setUpRoles();
    }

    private function setUpRoles()
    {
        //
    }

    private function mockDeepLTranslations()
    {
        Config::set('services.deepl.key', '::fake-key::');
        Translate::allowToRun()->andReturn(new TextResult(
            text: '::translated text::',
            detectedSourceLang: 'en'
        ));
    }
}
