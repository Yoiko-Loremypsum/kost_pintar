<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagihanRequest;
use App\Models\BuktiTransfer;
use App\Models\Penghuni;
use App\Models\Tagihan;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihan = Tagihan::with(['penghuni.kamar', 'buktiTransfer'])
                          ->latest()
                          ->paginate(15);
        return view('admin.tagihan.index', compact('tagihan'));
    }

    public function create()
    {
        $penghuni = Penghuni::with('kamar')->get();
        $bulanList = $this->getBulanList();
        $tahunList = range(date('Y') - 1, date('Y') + 1);
        return view('admin.tagihan.create', compact('penghuni', 'bulanList', 'tahunList'));
    }

    public function store(StoreTagihanRequest $request)
    {
        $penghuni = Penghuni::with('kamar')->findOrFail($request->penghuni_id);

        // Cek duplikasi tagihan pada bulan & tahun yang sama
        $exists = Tagihan::where('penghuni_id', $penghuni->id)
                         ->where('bulan', $request->bulan)
                         ->where('tahun', $request->tahun)
                         ->exists();

        if ($exists) {
            return back()->with('error', 'Tagihan untuk penghuni ini pada bulan dan tahun tersebut sudah ada.')
                         ->withInput();
        }

        // Hitung total tagihan
        $hargaDasar      = $penghuni->kamar->harga_dasar;
        $totalBiayaAlat  = $penghuni->total_biaya_alat;
        $totalTagihan    = $hargaDasar + $totalBiayaAlat;

        Tagihan::create([
            'penghuni_id'     => $penghuni->id,
            'bulan'           => $request->bulan,
            'tahun'           => $request->tahun,
            'harga_dasar'     => $hargaDasar,
            'total_biaya_alat'=> $totalBiayaAlat,
            'total_tagihan'   => $totalTagihan,
            'status'          => Tagihan::STATUS_BELUM_LUNAS,
        ]);

        return redirect()->route('admin.tagihan.index')
            ->with('success', 'Tagihan berhasil dibuat.');
    }

    public function show(Tagihan $tagihan)
    {
        $tagihan->load(['penghuni.kamar', 'penghuni.user', 'buktiTransfer']);
        return view('admin.tagihan.show', compact('tagihan'));
    }

    // Admin validasi pembayaran → ubah status jadi Lunas
    public function verifikasi(Tagihan $tagihan)
    {
        if (!$tagihan->isMenungguVerifikasi()) {
            return back()->with('error', 'Tagihan tidak dalam status Menunggu Verifikasi.');
        }

        $tagihan->update([
            'status'        => Tagihan::STATUS_LUNAS,
            'tanggal_lunas' => now()->toDateString(),
        ]);

        return back()->with('success', 'Pembayaran berhasil diverifikasi. Status tagihan menjadi Lunas.');
    }

    // Tolak / reset ke Belum Lunas
    public function tolak(Tagihan $tagihan)
    {
        if (!$tagihan->isMenungguVerifikasi()) {
            return back()->with('error', 'Tagihan tidak dalam status Menunggu Verifikasi.');
        }

        // Hapus bukti transfer
        if ($tagihan->buktiTransfer) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($tagihan->buktiTransfer->file_bukti);
            $tagihan->buktiTransfer->delete();
        }

        $tagihan->update(['status' => Tagihan::STATUS_BELUM_LUNAS]);

        return back()->with('warning', 'Pembayaran ditolak. Status tagihan kembali ke Belum Lunas.');
    }

    public function destroy(Tagihan $tagihan)
    {
        if ($tagihan->buktiTransfer) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($tagihan->buktiTransfer->file_bukti);
        }
        $tagihan->delete();
        return redirect()->route('admin.tagihan.index')
            ->with('success', 'Tagihan berhasil dihapus.');
    }

    private function getBulanList(): array
    {
        return [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
    }
}
