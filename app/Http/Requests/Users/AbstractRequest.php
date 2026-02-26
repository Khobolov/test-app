<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;

abstract class AbstractRequest extends FormRequest
{
    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'last_name' => 'last name',
            'email' => 'email address',
            'addresses.*.country' => 'country',
            'addresses.*.city' => 'city',
            'addresses.*.post_code' => 'post code',
            'addresses.*.street' => 'street',
        ];
    }
}
