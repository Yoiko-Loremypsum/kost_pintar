<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePenghuniRequest;
use App\Http\Requests\UpdatePenghuniRequest;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghuni = Penghuni::with(['user', 'kamar'])->latest()->paginate(10);
        return view('admin.penghuni.index', compact('penghuni'));
    }

    public function create()
    {
        // User yang belum punya penghuni dan berstatus penghuni
        $users = User::where('role', 'penghuni')
                     ->doesntHave('penghuni')
                     ->get();
        // Kamar yang Kosong
        $kamar = Kamar::where('status_kamar', 'Kosong')->get();
        return view('admin.penghuni.create', compact('users', 'kamar'));
    }

    public function store(StorePenghuniRequest $request)
    {
        $data = $request->validated();

        // Proses alat tambahan
        if (isset($data['alat_tambahan'])) {
            // alat_tambahan sudah dalam bentuk array dari form
        } else {
            $data['alat_tambahan'] = null;
        }

        $penghuni = Penghuni::create($data);

        // Update status kamar → Terisi
        Kamar::find($data['kamar_id'])->update(['status_kamar' => 'Terisi']);

        return redirect()->route('admin.penghuni.index')
            ->with('success', 'Penghuni berhasil ditambahkan.');
    }

    public function show(Penghuni $penghuni)
    {
        $penghuni->load(['user', 'kamar.fotoFasilitas', 'tagihan.buktiTransfer']);
        return view('admin.penghuni.show', compact('penghuni'));
    }

    public function edit(Penghuni $penghuni)
    {
        $penghuni->load(['user', 'kamar']);
        // Kamar Kosong + kamar yang sedang ditempati penghuni ini
        $kamar = Kamar::where('status_kamar', 'Kosong')
                      ->orWhere('id', $penghuni->kamar_id)
                      ->get();
        return view('admin.penghuni.edit', compact('penghuni', 'kamar'));
    }

    public function update(UpdatePenghuniRequest $request, Penghuni $penghuni)
    {
        $data = $request->validated();

        $kamarLama = $penghuni->kamar_id;
        $kamarBaru = $data['kamar_id'];

        if (!isset($data['alat_tambahan'])) {
            $data['alat_tambahan'] = null;
        }

        $penghuni->update($data);

        // Jika kamar berubah, update status kamar
        if ($kamarLama != $kamarBaru) {
            Kamar::find($kamarLama)->update(['status_kamar' => 'Kosong']);
            Kamar::find($kamarBaru)->update(['status_kamar' => 'Terisi']);
        }

        return redirect()->route('admin.penghuni.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(Penghuni $penghuni)
    {
        $kamarId = $penghuni->kamar_id;
        $penghuni->delete();

        // Update status kamar → Kosong
        Kamar::find($kamarId)?->update(['status_kamar' => 'Kosong']);

        return redirect()->route('admin.penghuni.index')
            ->with('success', 'Penghuni berhasil dihapus.');
    }
}
