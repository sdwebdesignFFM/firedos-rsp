<?php

use Illuminate\Support\Str;

it('should create a safe password', function () {
    $password = Str::password(12);

    expect(strlen($password))->toBe(12);
    expect(preg_match('/[a-z]/', $password))->toBe(1);
    expect(preg_match('/[A-Z]/', $password))->toBe(1);
    expect(preg_match('/[0-9]/', $password))->toBe(1);
    expect(preg_match('/[~!#$%^&*()\-_.<>\?\/\\\{\}\[\]\|:;]/', $password))->toBe(1);
    expect(preg_match('/\s/', $password))->toBe(0);
});
