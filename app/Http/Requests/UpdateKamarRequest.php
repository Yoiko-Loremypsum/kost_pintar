<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $kamarId = $this->route('kamar');

        return [
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar,' . $kamarId,
            'harga_dasar' => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string|max:1000',
            'status_kamar'=> 'required|in:Kosong,Terisi',
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_kamar.required' => 'Nomor kamar wajib diisi.',
            'nomor_kamar.unique'   => 'Nomor kamar sudah digunakan.',
            'harga_dasar.required' => 'Harga dasar wajib diisi.',
            'status_kamar.required'=> 'Status kamar wajib dipilih.',
        ];
    }
}
