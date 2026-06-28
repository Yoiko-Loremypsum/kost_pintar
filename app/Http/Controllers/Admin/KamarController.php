<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKamarRequest;
use App\Http\Requests\UpdateKamarRequest;
use App\Models\FotoFasilitas;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::withCount('fotoFasilitas')->latest()->paginate(10);
        return view('admin.kamar.index', compact('kamar'));
    }

    public function create()
    {
        return view('admin.kamar.create');
    }

    public function store(StoreKamarRequest $request)
    {
        Kamar::create($request->validated());
        return redirect()->route('admin.kamar.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Kamar $kamar)
    {
        $kamar->load('fotoFasilitas', 'penghuni.user');
        return view('admin.kamar.show', compact('kamar'));
    }

    public function edit(Kamar $kamar)
    {
        return view('admin.kamar.edit', compact('kamar'));
    }

    public function update(UpdateKamarRequest $request, Kamar $kamar)
    {
        $kamar->update($request->validated());
        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->penghuni) {
            return back()->with('error', 'Kamar tidak dapat dihapus karena masih ditempati penghuni.');
        }

        // Hapus semua foto
        foreach ($kamar->fotoFasilitas as $foto) {
            Storage::disk('public')->delete($foto->path_foto);
        }

        $kamar->delete();
        return redirect()->route('admin.kamar.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }

    // Upload foto fasilitas
    public function uploadFoto(Request $request, Kamar $kamar)
    {
        $request->validate([
            'foto.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto.*.required' => 'Foto wajib diunggah.',
            'foto.*.image'    => 'File harus berupa gambar.',
            'foto.*.mimes'    => 'Format foto: JPG, JPEG, PNG, WEBP.',
            'foto.*.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $uploaded = 0;
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $namaFoto = $file->getClientOriginalName();
                $pathFoto = $file->store('foto-fasilitas', 'public');

                FotoFasilitas::create([
                    'kamar_id'  => $kamar->id,
                    'nama_foto' => $namaFoto,
                    'path_foto' => $pathFoto,
                ]);
                $uploaded++;
            }
        }

        return back()->with('success', $uploaded . ' foto berhasil diunggah.');
    }

    // Hapus foto fasilitas
    public function hapusFoto(FotoFasilitas $foto)
    {
        Storage::disk('public')->delete($foto->path_foto);
        $foto->delete();
        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
