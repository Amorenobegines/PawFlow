<?php

use Illuminate\Support\Facades\Validator;

test('validation errors are displayed in Spanish', function () {
    expect(config('app.locale'))->toBe('es');

    $validator = Validator::make(
        ['email' => 'not-an-email'],
        ['email' => ['required', 'email']]
    );

    expect($validator->errors()->first('email'))
        ->toBe('El campo correo electrónico debe ser una dirección de correo electrónico válida.');
});
