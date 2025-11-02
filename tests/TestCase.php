<?php

namespace Tests;

use App\Actions\Translate;
use Database\Seeders\RoleSeeder;
use DeepL\TextResult;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use LazilyRefreshDatabase;

    protected $connectionsToTransact = ['mysql', 'erp'];

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('do');
        Storage::fake('do_public');
        $this->mockDeepLTranslations();
        $this->setUpRoles();
    }

    private function setUpRoles(): void
    {
        $this->seed(RoleSeeder::class);
    }

    private function mockDeepLTranslations(): void
    {
        Config::set('services.deepl.key', '::fake-key::');
        Translate::allowToRun()->andReturn(new TextResult(
            text: '::translated text::',
            detectedSourceLang: 'en',
            billedCharacters: 100
        ));
    }
}
