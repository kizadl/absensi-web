<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceCheckRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            // Optional reverse-geocoded address sent by the mobile client;
            // persisted into check_in_address / check_out_address by the controller.
            'address' => ['nullable', 'string', 'max:255'],
        ];
    }
}
