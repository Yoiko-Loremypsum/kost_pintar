@extends('layouts.app')

@section('title', 'Detail Penghuni')
@section('page-title', 'Detail Penghuni')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.penghuni.index') }}" style="color:#818cf8;">Data Penghuni</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge" style="color:#67e8f9;"></i>
                    <span>Profil Penghuni</span>
                </div>
                <a href="{{ route('admin.penghuni.edit', $penghuni) }}" class="btn btn-sm"
                   style="background:rgba(245,158,11,0.15);color:#fcd34d;border:1px solid rgba(245,158,11,0.2);">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#06b6d4);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;margin:0 auto;">
                        {{ strtoupper(substr($penghuni->nama, 0, 1)) }}
                    </div>
                    <h4 class="mt-3 mb-1">{{ $penghuni->nama }}</h4>
                    <span class="badge" style="background:rgba(79,70,229,0.15);color:#818cf8;">
                        <i class="bi bi-envelope-fill me-1"></i> {{ $penghuni->user->email }}
                    </span>
                </div>

                <div class="d-flex flex-column gap-3">
                    <div>
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;margin-bottom:.25rem;">NOMOR HP</div>
                        <div style="font-size:.875rem;font-weight:500;">{{ $penghuni->nomor_hp }}</div>
                    </div>
                    <div>
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;margin-bottom:.25rem;">TANGGAL MASUK</div>
                        <div style="font-size:.875rem;font-weight:500;">{{ $penghuni->tanggal_masuk->format('d M Y') }}</div>
                    </div>
                    <div>
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;margin-bottom:.25rem;">ALAMAT ASAL</div>
                        <div style="font-size:.875rem;font-weight:500;line-height:1.5;">{{ $penghuni->alamat }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        {{-- Kamar & Alat Tambahan --}}
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card h-100" style="background:linear-gradient(135deg,rgba(79,70,229,0.1),rgba(30,41,59,1));border:1px solid rgba(79,70,229,0.3);">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width:40px;height:40px;border-radius:10px;background:rgba(79,70,229,0.2);display:flex;align-items:center;justify-content:center;font-size:1.2rem;">
                                🚪
                            </div>
                            <div>
                                <div style="font-size:.75rem;color:#a5b4fc;font-weight:600;text-transform:uppercase;">Kamar Aktif</div>
                                <div style="font-size:1.25rem;font-weight:700;color:#fff;">No. {{ $penghuni->kamar->nomor_kamar }}</div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <div style="font-size:.75rem;color:#94a3b8;">Harga Dasar</div>
                                <div style="font-weight:600;color:#6ee7b7;">{{ $penghuni->kamar->harga_dasar_formatted }}</div>
                            </div>
                            <a href="{{ route('admin.kamar.show', $penghuni->kamar) }}" class="btn btn-sm"
                               style="background:rgba(255,255,255,0.1);color:#fff;border:none;">Detail Kamar <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center gap-2">
                        <i class="bi bi-plug-fill" style="color:#fcd34d;"></i>
                        <span>Alat Tambahan</span>
                    </div>
                    <div class="card-body p-0">
                        @if($penghuni->alat_tambahan && count($penghuni->alat_tambahan) > 0)
                            <ul class="list-group list-group-flush" style="border-radius:0;">
                                @foreach($penghuni->alat_tambahan as $alat)
                                <li class="list-group-item d-flex justify-content-between align-items-center"
                                    style="background:transparent;border-color:var(--border);padding:.75rem 1.25rem;">
                                    <span style="font-size:.875rem;">{{ $alat['nama'] }}</span>
                                    <span style="font-weight:600;font-size:.875rem;color:#fcd34d;">Rp {{ number_format($alat['biaya'],0,',','.') }}</span>
                                </li>
                                @endforeach
                            </ul>
                            <div class="p-3 border-top" style="border-color:var(--border)!important;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span style="font-size:.8rem;color:#94a3b8;font-weight:600;">TOTAL BIAYA ALAT</span>
                                    <span style="font-weight:700;color:#6ee7b7;font-size:1.1rem;">{{ $penghuni->total_biaya_alat_formatted }}</span>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4" style="color:#64748b;">
                                <i class="bi bi-plug d-block mb-1 fs-3"></i>
                                Tidak ada alat tambahan
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Riwayat Tagihan --}}
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-receipt-cutoff" style="color:#6ee7b7;"></i>
                    <span>Riwayat Tagihan</span>
                </div>
                <a href="{{ route('admin.tagihan.create') }}" class="btn btn-sm"
                   style="background:rgba(16,185,129,0.15);color:#6ee7b7;border:1px solid rgba(16,185,129,0.2);">
                    <i class="bi bi-plus-lg me-1"></i> Buat Tagihan
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penghuni->tagihan as $tagihan)
                            <tr>
                                <td>{{ $tagihan->bulan }} {{ $tagihan->tahun }}</td>
                                <td style="font-weight:600;">{{ $tagihan->total_tagihan_formatted }}</td>
                                <td><span class="badge bg-{{ $tagihan->status_badge }}">{{ $tagihan->status }}</span></td>
                                <td>
                                    <a href="{{ route('admin.tagihan.show', $tagihan) }}" class="btn btn-sm"
                                       style="background:rgba(6,182,212,0.15);color:#67e8f9;border:1px solid rgba(6,182,212,0.2);">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4" style="color:#64748b;">Belum ada riwayat tagihan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
