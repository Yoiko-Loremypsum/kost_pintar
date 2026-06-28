@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('breadcrumb')
    <li class="breadcrumb-item active">Profil</li>
@endsection

@section('content')
@if(!$penghuni)
    <div class="alert alert-warning">
        Anda belum terdaftar sebagai penghuni kamar.
    </div>
@else
<div class="row g-4">
    {{-- Data Diri --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-person-lines-fill" style="color:#818cf8;"></i>
                <span>Informasi Pribadi</span>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#06b6d4);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;margin:0 auto;">
                        {{ strtoupper(substr($penghuni->nama, 0, 1)) }}
                    </div>
                    <h4 class="mt-3 mb-1">{{ $penghuni->nama }}</h4>
                    <span style="color:#94a3b8;font-size:.875rem;">{{ $user->email }}</span>
                </div>

                <ul class="list-group list-group-flush" style="border-radius:10px;overflow:hidden;border:1px solid var(--border);">
                    <li class="list-group-item" style="background:transparent;border-color:var(--border);">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;">NOMOR HP</div>
                        <div style="font-weight:500;">{{ $penghuni->nomor_hp }}</div>
                    </li>
                    <li class="list-group-item" style="background:transparent;border-color:var(--border);">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;">TANGGAL MASUK</div>
                        <div style="font-weight:500;">{{ $penghuni->tanggal_masuk->format('d F Y') }}</div>
                    </li>
                    <li class="list-group-item" style="background:transparent;border-color:var(--border);">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;">ALAMAT ASAL</div>
                        <div style="font-weight:500;">{{ $penghuni->alamat }}</div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Data Kamar --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-door-open-fill" style="color:#6ee7b7;"></i>
                <span>Data Kamar Saya</span>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-4 p-3" style="background:linear-gradient(135deg,rgba(16,185,129,0.1),rgba(30,41,59,1));border:1px solid rgba(16,185,129,0.2);border-radius:10px;">
                    <div style="font-size:3rem;line-height:1;">🚪</div>
                    <div>
                        <div style="font-size:.875rem;color:#6ee7b7;font-weight:600;text-transform:uppercase;">Nomor Kamar</div>
                        <div style="font-size:1.75rem;font-weight:700;color:#fff;">{{ $penghuni->kamar->nomor_kamar }}</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;">HARGA DASAR (Per Bulan)</div>
                        <div style="font-weight:600;font-size:1.2rem;color:#6ee7b7;">{{ $penghuni->kamar->harga_dasar_formatted }}</div>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;">TOTAL ALAT TAMBAHAN</div>
                        <div style="font-weight:600;font-size:1.2rem;color:#fcd34d;">{{ $penghuni->total_biaya_alat_formatted }}</div>
                    </div>
                </div>

                @if($penghuni->kamar->deskripsi)
                    <div class="mb-4">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;margin-bottom:.5rem;">DESKRIPSI FASILITAS</div>
                        <p style="font-size:.875rem;color:#94a3b8;line-height:1.6;">{{ $penghuni->kamar->deskripsi }}</p>
                    </div>
                @endif

                @if($penghuni->kamar->fotoFasilitas->isNotEmpty())
                    <div>
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;margin-bottom:.5rem;">GALERI KAMAR</div>
                        <div class="row g-2">
                            @foreach($penghuni->kamar->fotoFasilitas as $foto)
                                <div class="col-4 col-sm-3">
                                    <a href="{{ $foto->url_foto }}" target="_blank">
                                        <img src="{{ $foto->url_foto }}" class="w-100" style="object-fit:cover;aspect-ratio:1;border-radius:8px;border:1px solid var(--border);transition:.2s;" onmouseover="this.style.opacity=0.8" onmouseout="this.style.opacity=1">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection
