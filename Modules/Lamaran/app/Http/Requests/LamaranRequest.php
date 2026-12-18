<?php

namespace Modules\Lamaran\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LamaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'lowongan_id' => ['required', 'integer', 'exists:lowongans,id'],
            'deskripsi_lamaran' => ['required', 'string', 'max:5000'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ];
    }
}
