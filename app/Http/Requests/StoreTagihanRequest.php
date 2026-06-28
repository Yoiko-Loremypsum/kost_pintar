<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'penghuni_id' => 'required|exists:penghuni,id',
            'bulan'       => 'required|string',
            'tahun'       => 'required|integer|min:2000|max:2100',
        ];
    }

    public function messages(): array
    {
        return [
            'penghuni_id.required' => 'Penghuni wajib dipilih.',
            'bulan.required'       => 'Bulan wajib dipilih.',
            'tahun.required'       => 'Tahun wajib diisi.',
        ];
    }
}
