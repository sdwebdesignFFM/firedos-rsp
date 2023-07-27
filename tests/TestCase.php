<?php

namespace Tests;

use App\Actions\Translate;
use DeepL\TextResult;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mockDeepLTranslations();
        $this->setUpRoles();
    }

    private function setUpRoles()
    {
        //
    }

    private function mockDeepLTranslations()
    {
        Translate::allowToRun()->andReturn(new TextResult(
            text: '::translated text::',
            detectedSourceLang: 'en'
        ));
    }
}
