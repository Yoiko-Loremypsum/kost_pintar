<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Tagihan;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanIni  = date('n');
        $tahunIni  = date('Y');
        $namaBulan = $this->getNamaBulan($bulanIni);

        $data = [
            'jumlah_kamar'        => Kamar::count(),
            'kamar_kosong'        => Kamar::where('status_kamar', 'Kosong')->count(),
            'kamar_terisi'        => Kamar::where('status_kamar', 'Terisi')->count(),
            'jumlah_penghuni'     => Penghuni::count(),
            'tagihan_belum_lunas' => Tagihan::where('status', Tagihan::STATUS_BELUM_LUNAS)->count(),
            'tagihan_menunggu'    => Tagihan::where('status', Tagihan::STATUS_MENUNGGU_VERIFIKASI)->count(),
            'tagihan_lunas'       => Tagihan::where('status', Tagihan::STATUS_LUNAS)->count(),
            'total_pemasukan'     => Tagihan::where('status', Tagihan::STATUS_LUNAS)
                                        ->whereMonth('updated_at', $bulanIni)
                                        ->whereYear('updated_at', $tahunIni)
                                        ->sum('total_tagihan'),
            'nama_bulan'          => $namaBulan,
            'tagihan_terbaru'     => Tagihan::with(['penghuni.kamar'])
                                        ->latest()
                                        ->take(5)
                                        ->get(),
        ];

        return view('admin.dashboard', compact('data'));
    }

    private function getNamaBulan(int $bulan): string
    {
        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $bulanList[$bulan] ?? '';
    }
}
