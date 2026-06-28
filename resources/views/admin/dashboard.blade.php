@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- ─── Stat Cards ─────────────────────────────────────────── --}}
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card primary">
            <div class="icon-box" style="background:rgba(79,70,229,0.2);">
                <i class="bi bi-door-open-fill" style="color:#818cf8;"></i>
            </div>
            <div class="stat-value">{{ $data['jumlah_kamar'] }}</div>
            <div class="stat-label">Total Kamar</div>
            <div class="mt-2" style="font-size:.75rem;">
                <span class="text-success me-2"><i class="bi bi-circle-fill" style="font-size:.5rem;"></i> {{ $data['kamar_terisi'] }} Terisi</span>
                <span style="color:#94a3b8;"><i class="bi bi-circle" style="font-size:.5rem;"></i> {{ $data['kamar_kosong'] }} Kosong</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card info">
            <div class="icon-box" style="background:rgba(6,182,212,0.2);">
                <i class="bi bi-people-fill" style="color:#67e8f9;"></i>
            </div>
            <div class="stat-value">{{ $data['jumlah_penghuni'] }}</div>
            <div class="stat-label">Total Penghuni</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card danger">
            <div class="icon-box" style="background:rgba(239,68,68,0.2);">
                <i class="bi bi-receipt-cutoff" style="color:#fca5a5;"></i>
            </div>
            <div class="stat-value">{{ $data['tagihan_belum_lunas'] + $data['tagihan_menunggu'] }}</div>
            <div class="stat-label">Tagihan Belum Lunas</div>
            <div class="mt-2" style="font-size:.75rem;">
                <span style="color:#fca5a5;" class="me-2">
                    <i class="bi bi-x-circle" style="font-size:.75rem;"></i> {{ $data['tagihan_belum_lunas'] }} Belum Bayar
                </span>
                <span style="color:#fcd34d;">
                    <i class="bi bi-clock" style="font-size:.75rem;"></i> {{ $data['tagihan_menunggu'] }} Menunggu
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card success">
            <div class="icon-box" style="background:rgba(16,185,129,0.2);">
                <i class="bi bi-cash-coin" style="color:#6ee7b7;"></i>
            </div>
            <div class="stat-value" style="font-size:1.3rem;">
                Rp {{ number_format($data['total_pemasukan'], 0, ',', '.') }}
            </div>
            <div class="stat-label">Pemasukan Bulan {{ $data['nama_bulan'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- ─── Tagihan Terbaru ─────────────────────── --}}
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-receipt-cutoff" style="color:#818cf8;"></i>
                    <span>Tagihan Terbaru</span>
                </div>
                <a href="{{ route('admin.tagihan.index') }}" class="btn btn-sm" style="background:rgba(79,70,229,0.15);color:#818cf8;border:1px solid rgba(79,70,229,0.3);">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Penghuni</th>
                                <th>Kamar</th>
                                <th>Periode</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data['tagihan_terbaru'] as $tagihan)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm" style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#06b6d4);display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0;">
                                            {{ strtoupper(substr($tagihan->penghuni->nama, 0, 1)) }}
                                        </div>
                                        <div style="font-size:.875rem;font-weight:500;">{{ $tagihan->penghuni->nama }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge" style="background:rgba(79,70,229,0.15);color:#818cf8;border:1px solid rgba(79,70,229,0.2);">
                                        No. {{ $tagihan->penghuni->kamar->nomor_kamar }}
                                    </span>
                                </td>
                                <td style="font-size:.8rem;">{{ $tagihan->bulan }} {{ $tagihan->tahun }}</td>
                                <td style="font-weight:600;">{{ $tagihan->total_tagihan_formatted }}</td>
                                <td>
                                    <span class="badge bg-{{ $tagihan->status_badge }}">{{ $tagihan->status }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4" style="color:#64748b;">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada tagihan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Quick Actions ───────────────────────── --}}
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-lightning-charge-fill" style="color:#fcd34d;"></i>
                <span>Aksi Cepat</span>
            </div>
            <div class="card-body d-flex flex-column gap-3">
                <a href="{{ route('admin.kamar.create') }}" class="btn btn-sm text-start d-flex align-items-center gap-3 p-3"
                    style="background:rgba(79,70,229,0.1);border:1px solid rgba(79,70,229,0.2);color:#a5b4fc;border-radius:10px;">
                    <i class="bi bi-plus-circle-fill fs-5"></i>
                    <div>
                        <div style="font-weight:600;">Tambah Kamar Baru</div>
                        <div style="font-size:.75rem;opacity:.7;">Daftarkan kamar baru</div>
                    </div>
                </a>
                <a href="{{ route('admin.penghuni.create') }}" class="btn btn-sm text-start d-flex align-items-center gap-3 p-3"
                    style="background:rgba(6,182,212,0.1);border:1px solid rgba(6,182,212,0.2);color:#67e8f9;border-radius:10px;">
                    <i class="bi bi-person-plus-fill fs-5"></i>
                    <div>
                        <div style="font-weight:600;">Tambah Penghuni Baru</div>
                        <div style="font-size:.75rem;opacity:.7;">Daftarkan penghuni baru</div>
                    </div>
                </a>
                <a href="{{ route('admin.tagihan.create') }}" class="btn btn-sm text-start d-flex align-items-center gap-3 p-3"
                    style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.2);color:#6ee7b7;border-radius:10px;">
                    <i class="bi bi-receipt-cutoff fs-5"></i>
                    <div>
                        <div style="font-weight:600;">Buat Tagihan Baru</div>
                        <div style="font-size:.75rem;opacity:.7;">Buat tagihan bulanan</div>
                    </div>
                </a>
                @if($data['tagihan_menunggu'] > 0)
                <a href="{{ route('admin.tagihan.index') }}" class="btn btn-sm text-start d-flex align-items-center gap-3 p-3"
                    style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);color:#fcd34d;border-radius:10px;">
                    <i class="bi bi-clock-fill fs-5"></i>
                    <div>
                        <div style="font-weight:600;">{{ $data['tagihan_menunggu'] }} Menunggu Verifikasi</div>
                        <div style="font-size:.75rem;opacity:.7;">Klik untuk verifikasi</div>
                    </div>
                </a>
                @endif
            </div>
        </div>

        {{-- Ringkasan Status Tagihan --}}
        <div class="card mt-4">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-pie-chart-fill" style="color:#818cf8;"></i>
                <span>Status Tagihan</span>
            </div>
            <div class="card-body">
                @php
                $totalTagihan  = $data['tagihan_belum_lunas'] + $data['tagihan_menunggu'] + $data['tagihan_lunas'];
                $pctBelumLunas = ($totalTagihan > 0 ? round($data['tagihan_belum_lunas'] / $totalTagihan * 100, 2) : 0) . '%';
                $pctMenunggu   = ($totalTagihan > 0 ? round($data['tagihan_menunggu'] / $totalTagihan * 100, 2) : 0) . '%';
                $pctLunas      = ($totalTagihan > 0 ? round($data['tagihan_lunas'] / $totalTagihan * 100, 2) : 0) . '%';
                @endphp
                <div class="d-flex flex-column gap-3">
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:.8rem;color:#fca5a5;">Belum Lunas</span>
                            <span style="font-size:.8rem;font-weight:700;">{{ $data['tagihan_belum_lunas'] }}</span>
                        </div>
                        <div class="progress" style="height:6px;background:rgba(255,255,255,0.08);">
                            <div class="progress-bar bg-danger" style="width:{{ $pctBelumLunas }}"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:.8rem;color:#fcd34d;">Menunggu Verifikasi</span>
                            <span style="font-size:.8rem;font-weight:700;">{{ $data['tagihan_menunggu'] }}</span>
                        </div>
                        <div class="progress" style="height:6px;background:rgba(255,255,255,0.08);">
                            <div class="progress-bar bg-warning" style="width:{{ $pctMenunggu }}"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:.8rem;color:#6ee7b7;">Lunas</span>
                            <span style="font-size:.8rem;font-weight:700;">{{ $data['tagihan_lunas'] }}</span>
                        </div>
                        <div class="progress" style="height:6px;background:rgba(255,255,255,0.08);">
                            <div class="progress-bar bg-success" style="width:{{ $pctLunas }}"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection