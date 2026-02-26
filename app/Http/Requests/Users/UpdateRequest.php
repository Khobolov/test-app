<?php

namespace App\Http\Requests\Users;

use Illuminate\Validation\Rule;

class UpdateRequest extends AbstractRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user')->id;

        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'addresses' => ['nullable', 'array'],
            'addresses.*.country' => ['required', 'string', 'max:255'],
            'addresses.*.city' => ['required', 'string', 'max:255'],
            'addresses.*.post_code' => ['required', 'string', 'max:20'],
            'addresses.*.street' => ['required', 'string', 'max:255'],
        ];
    }
}

