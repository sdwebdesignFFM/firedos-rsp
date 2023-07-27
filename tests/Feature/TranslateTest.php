<?php

use App\Actions\Translate;

it('should translate text from English to German', function () {
    $this->assertEquals('::translated text::', Translate::run('Hello world', 'EN', 'DE')->text);
});
