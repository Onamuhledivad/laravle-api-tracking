<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListUsersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'search' => ['nullable', 'string'],

            'role' => [
                'nullable',
                Rule::in(UserRole::values()),
            ],

            'is_active' => [
                'nullable',
                'boolean'
            ],

            'sort' => [
                'nullable',
                Rule::in([
                    'id',
                    'name',
                    'email',
                    'created_at'
                ])
            ],

            'direction' => [
                'nullable',
                Rule::in([
                    'asc',
                    'desc'
                ])
            ],

            'per_page' => [
                'nullable',
                'integer',
                'min:5',
                'max:100'
            ],
            
            'deleted' => [
                'nullable',
                Rule::in([
                    'with',
                    'only',
                ]),
            ],


        ];
    }
}
