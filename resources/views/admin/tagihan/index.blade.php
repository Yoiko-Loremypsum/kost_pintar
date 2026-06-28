@extends('layouts.app')

@section('title', 'Manajemen Tagihan')
@section('page-title', 'Manajemen Tagihan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Manajemen Tagihan</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-receipt-cutoff" style="color:#6ee7b7;"></i>
            <span>Daftar Tagihan</span>
            <span class="badge" style="background:rgba(16,185,129,0.2);color:#6ee7b7;">{{ $tagihan->total() }}</span>
        </div>
        <a href="{{ route('admin.tagihan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Buat Tagihan
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Periode</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tagihan as $t)
                    <tr>
                        <td style="color:#64748b;font-size:.8rem;">{{ $loop->iteration + ($tagihan->currentPage()-1)*$tagihan->perPage() }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $t->penghuni->nama }}</div>
                        </td>
                        <td>
                            <span class="badge" style="background:rgba(79,70,229,0.15);color:#818cf8;border:1px solid rgba(79,70,229,0.2);">
                                No. {{ $t->penghuni->kamar->nomor_kamar }}
                            </span>
                        </td>
                        <td style="font-size:.85rem;">{{ $t->bulan }} {{ $t->tahun }}</td>
                        <td style="font-weight:600;color:#6ee7b7;">{{ $t->total_tagihan_formatted }}</td>
                        <td>
                            <span class="badge bg-{{ $t->status_badge }}">{{ $t->status }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.tagihan.show', $t) }}" class="btn btn-sm" title="Detail"
                                   style="background:rgba(6,182,212,0.15);color:#67e8f9;border:1px solid rgba(6,182,212,0.2);">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                @if($t->isBelumLunas())
                                <form action="{{ route('admin.tagihan.destroy', $t) }}" method="POST"
                                      onsubmit="return confirm('Hapus tagihan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" title="Hapus"
                                            style="background:rgba(239,68,68,0.15);color:#fca5a5;border:1px solid rgba(239,68,68,0.2);">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5" style="color:#64748b;">
                            <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                            Belum ada data tagihan.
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
