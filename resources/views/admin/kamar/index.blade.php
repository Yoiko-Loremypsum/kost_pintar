@extends('layouts.app')

@section('title', 'Data Kamar')
@section('page-title', 'Data Kamar')

@section('breadcrumb')
    <li class="breadcrumb-item active">Data Kamar</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            
            <!-- Header -->
            <div class="card-header py-4 px-5 d-flex align-items-center justify-content-between"
                 style="background: linear-gradient(135deg, #166534 0%, #4ade80 100%); color: white;">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-door-open-fill fs-4"></i>
                    <div>
                        <h5 class="mb-0 fw-semibold">Daftar Kamar</h5>
                        <small class="opacity-75">Total: {{ $kamar->total() }} kamar</small>
                    </div>
                </div>
                
                <a href="{{ route('admin.kamar.create') }}" class="btn btn-light d-flex align-items-center gap-2 shadow-sm">
                    <i class="bi bi-plus-lg"></i> 
                    Tambah Kamar
                </a>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th>Nomor Kamar</th>
                                <th>Harga Dasar</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Status</th>
                                <th width="160" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kamar as $k)
                            <tr>
                                <td class="text-center text-muted small">
                                    {{ $loop->iteration + ($kamar->currentPage()-1)*$kamar->perPage() }}
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark">Kamar {{ $k->nomor_kamar }}</span>
                                </td>
                                <td>
                                    <span class="fw-semibold" style="color: #166534;">
                                        Rp {{ number_format($k->harga_dasar, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td style="max-width: 220px; font-size: 0.9rem; color: #64748b;">
                                    {{ Str::limit($k->deskripsi, 65, '...') ?: '-' }}
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-2" 
                                          style="background: #ecfdf5; color: #10b981; font-weight: 500;">
                                        <i class="bi bi-images me-1"></i>
                                        {{ $k->foto_fasilitas_count }} foto
                                    </span>
                                </td>
                                <td>
                                    @if($k->status_kamar === 'Kosong')
                                        <span class="badge rounded-pill px-3 py-2 bg-success">
                                            <i class="bi bi-circle-fill me-1" style="font-size: 0.6rem;"></i>Kosong
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-3 py-2 bg-warning text-dark">
                                            <i class="bi bi-circle-fill me-1" style="font-size: 0.6rem;"></i>Terisi
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('admin.kamar.show', $k) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.kamar.edit', $k) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.kamar.destroy', $k) }}" method="POST"
                                              onsubmit="return confirm('Yakin hapus kamar {{ $k->nomor_kamar }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-door-open fs-1 d-block mb-3"></i>
                                    Belum ada data kamar.<br>
                                    <a href="{{ route('admin.kamar.create') }}" class="text-success fw-medium">
                                        Tambah kamar baru sekarang
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($kamar->hasPages())
            <div class="card-footer bg-white border-top py-3 px-5">
                {{ $kamar->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection