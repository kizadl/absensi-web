<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'campus_name' => ['required', 'string', 'max:255'],
            'campus_lat' => ['required', 'numeric', 'between:-90,90'],
            'campus_lng' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:10', 'max:100000'],
            'timezone' => ['required', 'string', 'max:64', 'timezone'],
        ];
    }
}
