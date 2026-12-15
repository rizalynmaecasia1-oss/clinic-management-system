<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // authorization is enforced by AppointmentPolicy in the controller
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'max:150'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:1000'],
            // Upload hardening: content-based MIME check, type whitelist, max 2 MB
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'mimetypes:application/pdf,image/jpeg,image/png', 'max:2048'],
        ];
    }
}
