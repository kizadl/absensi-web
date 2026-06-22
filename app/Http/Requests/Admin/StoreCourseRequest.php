<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:courses,code'],
            'lecturer' => ['required', 'string', 'max:255'],
            'check_in_start' => ['required', 'date_format:H:i'],
            'late_after' => ['required', 'date_format:H:i', 'after:check_in_start'],
            'check_out_start' => ['required', 'date_format:H:i', 'after:late_after'],
        ];
    }

    public function messages(): array
    {
        return [
            'late_after.after' => 'Batas terlambat harus setelah jam masuk.',
            'check_out_start.after' => 'Jam pulang harus setelah batas terlambat.',
        ];
    }
}
