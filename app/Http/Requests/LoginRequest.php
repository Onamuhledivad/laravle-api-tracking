<?php

namespace App\Http\Requests;

use App\Http\Requests\ApiRequest;


class LoginRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ];
    }
}
