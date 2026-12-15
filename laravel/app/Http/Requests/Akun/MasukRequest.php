<?php

namespace App\Http\Requests\Akun;

use Illuminate\Foundation\Http\FormRequest;

/** FITUR 5: form masuk pengunjung. */
class MasukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return ['password' => 'kata sandi'];
    }
}
