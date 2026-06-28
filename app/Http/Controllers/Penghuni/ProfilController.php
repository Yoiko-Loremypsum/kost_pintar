<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user     = Auth::user();
        $penghuni = $user->penghuni;

        if ($penghuni) {
            $penghuni->load(['kamar.fotoFasilitas']);
        }

        return view('penghuni.profil', compact('user', 'penghuni'));
    }
}
