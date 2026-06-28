<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePenghuniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'user_id'        => 'required|exists:users,id|unique:penghuni,user_id',
            'kamar_id'       => 'required|exists:kamar,id|unique:penghuni,kamar_id',
            'nama'           => 'required|string|max:100',
            'nomor_hp'       => 'required|string|max:20',
            'alamat'         => 'required|string|max:500',
            'tanggal_masuk'  => 'required|date',
            'alat_tambahan'  => 'nullable|array',
            'alat_tambahan.*.nama'  => 'required_with:alat_tambahan|string|max:100',
            'alat_tambahan.*.biaya' => 'required_with:alat_tambahan|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required'  => 'User wajib dipilih.',
            'user_id.unique'    => 'User ini sudah terdaftar sebagai penghuni.',
            'kamar_id.required' => 'Kamar wajib dipilih.',
            'kamar_id.unique'   => 'Kamar ini sudah ditempati penghuni lain.',
            'nama.required'     => 'Nama wajib diisi.',
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'alamat.required'   => 'Alamat wajib diisi.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
        ];
    }
}
