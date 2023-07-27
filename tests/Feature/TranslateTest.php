<?php

use App\Actions\Translate;

it('should translate text from English to German', function () {
    Translate::clearFake();

    $this->assertEquals('Hallo Welt', Translate::run('Hello world', 'en', 'de'));
});
