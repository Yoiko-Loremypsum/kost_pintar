<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBuktiTransferRequest;
use App\Models\BuktiTransfer;
use App\Models\Tagihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class TagihanController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $penghuni = $user->penghuni;

        if (!$penghuni) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Data penghuni tidak ditemukan.');
        }

        $tagihan = Tagihan::where('penghuni_id', $penghuni->id)
                          ->with('buktiTransfer')
                          ->latest()
                          ->paginate(10);

        return view('penghuni.tagihan.index', compact('tagihan'));
    }

    public function show(Tagihan $tagihan)
    {
        // Pastikan hanya penghuni yang memiliki tagihan ini
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $penghuni = $user->penghuni;

        if (!$penghuni || $tagihan->penghuni_id !== $penghuni->id) {
            abort(403, 'Anda tidak berhak mengakses tagihan ini.');
        }

        $tagihan->load(['penghuni.kamar', 'buktiTransfer']);
        return view('penghuni.tagihan.show', compact('tagihan'));
    }

    public function uploadBukti(StoreBuktiTransferRequest $request, Tagihan $tagihan)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $penghuni = $user->penghuni;

        if (!$penghuni || $tagihan->penghuni_id !== $penghuni->id) {
            abort(403, 'Anda tidak berhak mengakses tagihan ini.');
        }

        if (!$tagihan->isBelumLunas()) {
            return back()->with('error', 'Bukti transfer hanya dapat diunggah saat status tagihan adalah Belum Lunas.');
        }

        // Hapus bukti lama jika ada
        if ($tagihan->buktiTransfer) {
            Storage::disk('public')->delete($tagihan->buktiTransfer->file_bukti);
            $tagihan->buktiTransfer->delete();
        }

        // Simpan file baru
        $file     = $request->file('file_bukti');
        $path     = $file->store('bukti-transfer', 'public');

        BuktiTransfer::create([
            'tagihan_id'    => $tagihan->id,
            'file_bukti'    => $path,
            'tanggal_upload'=> now()->toDateString(),
        ]);

        // Update status tagihan
        $tagihan->update(['status' => Tagihan::STATUS_MENUNGGU_VERIFIKASI]);

        return back()->with('success', 'Bukti transfer berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function downloadKuitansi(Tagihan $tagihan)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $penghuni = $user->penghuni;

        if (!$penghuni || $tagihan->penghuni_id !== $penghuni->id) {
            abort(403, 'Anda tidak berhak mengakses tagihan ini.');
        }

        if (!$tagihan->isLunas()) {
            return back()->with('error', 'Kuitansi hanya dapat diunduh jika tagihan sudah Lunas.');
        }

        $tagihan->load(['penghuni.kamar', 'penghuni.user']);

        $pdf = Pdf::loadView('pdf.kuitansi', compact('tagihan'))
                  ->setPaper('a4', 'portrait');

        $filename = 'Kuitansi-Pembayaran-' . $tagihan->bulan . '-' . $tagihan->tahun . '.pdf';
        return $pdf->download($filename);
    }
}
