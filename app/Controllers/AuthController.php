<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Actions\Auth\Login;
use App\Exceptions\ValidationException;
use App\Traits\ApiResponse;
use Flight;
use GeekGroveOfficial\PhpSmartValidator\Validator\Validator;

class AuthController
{
    use ApiResponse;

    public function login(): void
    {
        $request = Flight::request()->data->getData();

        $validator = new Validator($request, [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! $validator->validate()) {
            throw new ValidationException(getMessage('invalid_input'), $validator->errors());
        }

        $result = Login::execute($request['email'], $request['password']);
        $this->success($result, getMessage('login_success'));
    }
}
