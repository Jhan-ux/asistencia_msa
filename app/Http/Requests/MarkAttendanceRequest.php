<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MarkAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasPermissionTo('mark attendance');
    }

    public function rules(): array
    {
        return [
            'token' => ['required', 'string', 'size:32'],
            'type' => ['required', 'in:entry,exit'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    public function messages(): array
    {
        return [
            'token.required' => 'El token QR es obligatorio.',
            'type.in' => 'El tipo de marcado debe ser entrada o salida.',
        ];
    }
}
