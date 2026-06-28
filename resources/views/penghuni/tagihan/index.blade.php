@extends('layouts.app')

@section('title', 'Tagihan Saya')
@section('page-title', 'Daftar Tagihan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Tagihan Saya</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-receipt-cutoff" style="color:#818cf8;"></i>
        <span>Riwayat Tagihan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Periode Tagihan</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Bukti Transfer</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tagihan as $t)
                    <tr>
                        <td style="color:#64748b;font-size:.8rem;">{{ $loop->iteration + ($tagihan->currentPage()-1)*$tagihan->perPage() }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $t->bulan }} {{ $t->tahun }}</div>
                        </td>
                        <td style="font-weight:600;color:#6ee7b7;">{{ $t->total_tagihan_formatted }}</td>
                        <td>
                            <span class="badge bg-{{ $t->status_badge }}">{{ $t->status }}</span>
                        </td>
                        <td>
                            @if($t->buktiTransfer)
                                <span class="badge" style="background:rgba(6,182,212,0.15);color:#67e8f9;border:1px solid rgba(6,182,212,0.2);">
                                    <i class="bi bi-check2-circle me-1"></i> Terunggah
                                </span>
                            @else
                                <span style="font-size:.8rem;color:#94a3b8;">Belum ada</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('penghuni.tagihan.show', $t) }}" class="btn btn-sm"
                               style="background:rgba(79,70,229,0.15);color:#818cf8;border:1px solid rgba(79,70,229,0.2);">
                                Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color:#64748b;">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada riwayat tagihan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tagihan->hasPages())
    <div class="card-footer" style="background:transparent;border-top:1px solid rgba(255,255,255,0.08);">
        {{ $tagihan->links() }}
    </div>
    @endif
</div>
@endsection
