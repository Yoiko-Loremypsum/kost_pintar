@extends('layouts.app')

@section('title', 'Data Penghuni')
@section('page-title', 'Data Penghuni')

@section('breadcrumb')
    <li class="breadcrumb-item active">Data Penghuni</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-people-fill" style="color:#67e8f9;"></i>
            <span>Daftar Penghuni</span>
            <span class="badge" style="background:rgba(6,182,212,0.2);color:#67e8f9;">{{ $penghuni->total() }}</span>
        </div>
        <a href="{{ route('admin.penghuni.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i> Tambah Penghuni
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email Akun</th>
                        <th>Kamar</th>
                        <th>No. HP</th>
                        <th>Masuk</th>
                        <th>Alat Tambahan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penghuni as $p)
                    <tr>
                        <td style="color:#64748b;font-size:.8rem;">{{ $loop->iteration + ($penghuni->currentPage()-1)*$penghuni->perPage() }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#06b6d4);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;flex-shrink:0;">
                                    {{ strtoupper(substr($p->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:.875rem;">{{ $p->nama }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.8rem;color:#94a3b8;">{{ $p->user->email }}</td>
                        <td>
                            <span class="badge" style="background:rgba(79,70,229,0.15);color:#818cf8;border:1px solid rgba(79,70,229,0.2);">
                                No. {{ $p->kamar->nomor_kamar }}
                            </span>
                        </td>
                        <td style="font-size:.85rem;">{{ $p->nomor_hp }}</td>
                        <td style="font-size:.8rem;color:#94a3b8;">{{ $p->tanggal_masuk->format('d M Y') }}</td>
                        <td>
                            @if($p->alat_tambahan && count($p->alat_tambahan) > 0)
                                <span class="badge bg-info text-dark">{{ count($p->alat_tambahan) }} alat</span>
                            @else
                                <span style="color:#64748b;font-size:.8rem;">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.penghuni.show', $p) }}" class="btn btn-sm" title="Detail"
                                   style="background:rgba(6,182,212,0.15);color:#67e8f9;border:1px solid rgba(6,182,212,0.2);">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.penghuni.edit', $p) }}" class="btn btn-sm" title="Edit"
                                   style="background:rgba(245,158,11,0.15);color:#fcd34d;border:1px solid rgba(245,158,11,0.2);">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.penghuni.destroy', $p) }}" method="POST"
                                      onsubmit="return confirm('Hapus penghuni {{ $p->nama }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" title="Hapus"
                                            style="background:rgba(239,68,68,0.15);color:#fca5a5;border:1px solid rgba(239,68,68,0.2);">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color:#64748b;">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            Belum ada penghuni terdaftar
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($penghuni->hasPages())
    <div class="card-footer" style="background:transparent;border-top:1px solid rgba(255,255,255,0.08);">
        {{ $penghuni->links() }}
    </div>
    @endif
</div>
@endsection
