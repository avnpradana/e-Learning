<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // atur sesuai kebutuhan auth
    }

    public function rules(): array
    {
        return [
            'name'     => ['required','string','max:255'],
            'email'    => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:8'],
            'role'     => ['required', Rule::in(['admin','guru','siswa'])],
            'avatar'   => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ];
    }
}
