<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreBuktiTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'file_bukti' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'file_bukti.required' => 'File bukti transfer wajib diunggah.',
            'file_bukti.mimes'    => 'Format file harus JPG, JPEG, PNG, atau PDF.',
            'file_bukti.max'      => 'Ukuran file maksimal 2 MB.',
        ];
    }
}
