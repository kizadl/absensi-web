<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $id = $this->route('mahasiswa')->id;

        return [
            'name'     => ['required', 'string', 'max:255'],
            'nim'      => ['required', 'string', 'max:50', Rule::unique('users', 'nim')->ignore($id)],
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($id)],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'phone'    => ['nullable', 'string', 'max:30'],
        ];
    }
}
