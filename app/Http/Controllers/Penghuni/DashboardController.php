<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $penghuni = $user->penghuni;

        if (!$penghuni) {
            return view('penghuni.dashboard', ['penghuni' => null]);
        }

        $penghuni->load(['kamar.fotoFasilitas']);

        $data = [
            'penghuni'          => $penghuni,
            'tagihan_aktif'     => Tagihan::query()->where('penghuni_id', $penghuni->id)
                                    ->whereIn('status', [Tagihan::STATUS_BELUM_LUNAS, Tagihan::STATUS_MENUNGGU_VERIFIKASI])
                                    ->count(),
            'tagihan_terbaru'   => Tagihan::query()->where('penghuni_id', $penghuni->id)
                                    ->latest()
                                    ->first(),
            'total_tagihan_lunas' => Tagihan::query()->where('penghuni_id', $penghuni->id)
                                    ->where('status', Tagihan::STATUS_LUNAS)
                                    ->sum('total_tagihan'),
        ];

        return view('penghuni.dashboard', compact('data'));
    }
}
