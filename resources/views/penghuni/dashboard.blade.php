@extends('layouts.app')

@section('title', 'Dashboard Penghuni')
@section('page-title', 'Beranda')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
@if(!isset($data['penghuni']))
    <div class="alert alert-warning d-flex align-items-center gap-3 p-4">
        <i class="bi bi-exclamation-triangle-fill fs-2"></i>
        <div>
            <h5 class="mb-1">Akun Belum Dihubungkan</h5>
            <p class="mb-0">Akun Anda belum dihubungkan dengan data penghuni kamar. Silakan hubungi Bapak/Ibu Kos (Admin).</p>
        </div>
    </div>
@else
    <div class="row g-4 mb-4">
        {{-- Welcome Card --}}
        <div class="col-xl-8">
            <div class="card h-100" style="background:linear-gradient(135deg, rgba(79,70,229,0.1), rgba(15,23,42,1)); border-color:rgba(79,70,229,0.3);">
                <div class="card-body d-flex flex-column flex-md-row align-items-md-center gap-4 p-4">
                    <div style="width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#06b6d4);display:flex;align-items:center;justify-content:center;font-size:3rem;font-weight:700;flex-shrink:0;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="mb-1" style="font-weight:700;color:#fff;">Halo, {{ auth()->user()->name }}!</h3>
                        <p style="color:#94a3b8;font-size:1.1rem;margin-bottom:.5rem;">Selamat datang di KostPintar.</p>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <span class="badge" style="background:rgba(79,70,229,0.2);color:#a5b4fc;padding:.5rem .75rem;font-size:.85rem;">
                                <i class="bi bi-door-open-fill me-1"></i> Kamar {{ $data['penghuni']->kamar->nomor_kamar }}
                            </span>
                            <span class="badge" style="background:rgba(16,185,129,0.2);color:#6ee7b7;padding:.5rem .75rem;font-size:.85rem;">
                                <i class="bi bi-calendar-check-fill me-1"></i> Sejak {{ $data['penghuni']->tanggal_masuk->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Stats --}}
        <div class="col-xl-4">
            <div class="d-flex flex-column gap-4 h-100">
                <div class="stat-card {{ $data['tagihan_aktif'] > 0 ? 'danger' : 'success' }} flex-grow-1 d-flex flex-column justify-content-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box mb-0" style="background:rgba(255,255,255,0.1);">
                            <i class="bi bi-receipt-cutoff text-white"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $data['tagihan_aktif'] }}</div>
                            <div class="stat-label">Tagihan Perlu Dibayar</div>
                        </div>
                    </div>
                    @if($data['tagihan_aktif'] > 0)
                        <a href="{{ route('penghuni.tagihan.index') }}" class="btn btn-sm btn-outline-light mt-3 w-100">Lihat Tagihan</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Tagihan Bulan Ini --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-calendar2-month" style="color:#fcd34d;"></i>
                        <span>Tagihan Terakhir</span>
                    </div>
                    <a href="{{ route('penghuni.tagihan.index') }}" class="btn btn-sm" style="background:rgba(245,158,11,0.15);color:#fcd34d;border:1px solid rgba(245,158,11,0.2);">
                        Semua Tagihan
                    </a>
                </div>
                <div class="card-body">
                    @if($data['tagihan_terbaru'])
                        <div class="text-center mb-4">
                            <div style="font-size:.875rem;color:#94a3b8;font-weight:600;text-transform:uppercase;">Periode</div>
                            <div style="font-size:1.5rem;font-weight:700;color:#fff;">{{ $data['tagihan_terbaru']->bulan }} {{ $data['tagihan_terbaru']->tahun }}</div>
                        </div>
                        
                        <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:10px;padding:1.5rem;" class="text-center mb-4">
                            <div style="font-size:.875rem;color:#94a3b8;margin-bottom:.5rem;">Total Tagihan</div>
                            <div style="font-size:2rem;font-weight:800;color:#6ee7b7;">{{ $data['tagihan_terbaru']->total_tagihan_formatted }}</div>
                            <div class="mt-3">
                                <span class="badge bg-{{ $data['tagihan_terbaru']->status_badge }} px-3 py-2" style="font-size:.9rem;">
                                    Status: {{ $data['tagihan_terbaru']->status }}
                                </span>
                            </div>
                        </div>

                        @if($data['tagihan_terbaru']->isBelumLunas())
                            <a href="{{ route('penghuni.tagihan.show', $data['tagihan_terbaru']) }}" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-upload me-1"></i> Upload Bukti Pembayaran
                            </a>
                        @else
                            <a href="{{ route('penghuni.tagihan.show', $data['tagihan_terbaru']) }}" class="btn btn-outline-light w-100 py-2">
                                Lihat Detail
                            </a>
                        @endif
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-check-circle fs-1 d-block mb-2" style="color:#6ee7b7;"></i>
                            Belum ada tagihan
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Info Kamar Mini --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle" style="color:#67e8f9;"></i>
                        <span>Kamar Saya</span>
                    </div>
                    <a href="{{ route('penghuni.profil') }}" class="btn btn-sm" style="background:rgba(6,182,212,0.15);color:#67e8f9;border:1px solid rgba(6,182,212,0.2);">
                        Detail Profil
                    </a>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4 p-3" style="background:rgba(6,182,212,0.05);border:1px solid rgba(6,182,212,0.2);border-radius:10px;">
                        <div style="font-size:2.5rem;">🚪</div>
                        <div>
                            <div style="font-size:.875rem;color:#67e8f9;font-weight:600;">Nomor Kamar</div>
                            <div style="font-size:1.5rem;font-weight:700;color:#fff;">{{ $data['penghuni']->kamar->nomor_kamar }}</div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div style="font-size:.75rem;color:#94a3b8;font-weight:600;margin-bottom:.5rem;">FASILITAS KAMAR ({{ $data['penghuni']->kamar->fotoFasilitas->count() }} Foto)</div>
                        @if($data['penghuni']->kamar->fotoFasilitas->isNotEmpty())
                            <div class="d-flex gap-2" style="overflow-x:auto;padding-bottom:.5rem;">
                                @foreach($data['penghuni']->kamar->fotoFasilitas->take(3) as $foto)
                                    <img src="{{ $foto->url_foto }}" alt="Fasilitas" style="height:80px;width:120px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
                                @endforeach
                            </div>
                        @else
                            <div class="text-muted" style="font-size:.875rem;">Belum ada foto fasilitas kamar.</div>
                        @endif
                    </div>

                    <div>
                        <div style="font-size:.75rem;color:#94a3b8;font-weight:600;margin-bottom:.5rem;">ALAT TAMBAHAN ({{ $data['penghuni']->alat_tambahan ? count($data['penghuni']->alat_tambahan) : 0 }})</div>
                        <div style="font-weight:600;color:#fcd34d;">
                            {{ $data['penghuni']->total_biaya_alat_formatted }} / bulan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
