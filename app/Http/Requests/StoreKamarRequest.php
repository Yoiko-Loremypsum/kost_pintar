<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreKamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user && $user->isAdmin();
    }

    public function rules(): array
    {
        return [
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar',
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
            'harga_dasar.integer'  => 'Harga dasar harus berupa angka.',
            'status_kamar.required'=> 'Status kamar wajib dipilih.',
        ];
    }
}
