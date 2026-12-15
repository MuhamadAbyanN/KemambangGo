<?php

namespace App\Http\Requests\Akun;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/** FITUR 5: form daftar akun pengunjung. Peran selalu "customer"; tidak bisa dipilih dari form. */
class DaftarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)->letters()->numbers(), 'confirmed'],
            'setuju' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama', 'password' => 'kata sandi', 'setuju' => 'persetujuan'];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'setuju.accepted' => 'Centang persetujuan terlebih dahulu.',
        ];
    }

    /** Data akun yang aman disimpan. */
    public function akun(): array
    {
        return [
            'name' => $this->string('name')->trim()->toString(),
            'email' => strtolower($this->string('email')->trim()->toString()),
            'password' => $this->input('password'),
            'role' => 'customer',
        ];
    }
}
