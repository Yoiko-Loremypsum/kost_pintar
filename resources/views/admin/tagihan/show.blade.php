@extends('layouts.app')

@section('title', 'Detail Tagihan')
@section('page-title', 'Detail Tagihan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.tagihan.index') }}" style="color:#818cf8;">Manajemen Tagihan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-receipt" style="color:#818cf8;"></i>
                    <span>Informasi Tagihan</span>
                </div>
                <span class="badge bg-{{ $tagihan->status_badge }}">{{ $tagihan->status }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;margin-bottom:.25rem;">NAMA PENGHUNI</div>
                        <div style="font-size:1.1rem;font-weight:600;color:#e2e8f0;">{{ $tagihan->penghuni->nama }}</div>
                        <div style="font-size:.85rem;color:#94a3b8;">{{ $tagihan->penghuni->nomor_hp }}</div>
                    </div>
                    <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;margin-bottom:.25rem;">PERIODE</div>
                        <div style="font-size:1.1rem;font-weight:600;color:#e2e8f0;">{{ $tagihan->bulan }} {{ $tagihan->tahun }}</div>
                        <div style="font-size:.85rem;color:#94a3b8;">
                            Kamar {{ $tagihan->penghuni->kamar->nomor_kamar }}
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless table-sm mb-0">
                        <tbody style="border-top: 1px dashed var(--border); border-bottom: 1px dashed var(--border);">
                            <tr>
                                <td class="py-2" style="color:#94a3b8;">Harga Dasar Kamar</td>
                                <td class="text-end py-2" style="font-weight:500;">{{ $tagihan->harga_dasar_formatted }}</td>
                            </tr>
                            <tr>
                                <td class="py-2" style="color:#94a3b8;">Total Biaya Alat Tambahan</td>
                                <td class="text-end py-2" style="font-weight:500;">{{ $tagihan->total_biaya_alat_formatted }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="pt-3" style="font-weight:600;font-size:1.1rem;">Total Tagihan</td>
                                <td class="text-end pt-3" style="font-weight:700;font-size:1.25rem;color:#6ee7b7;">{{ $tagihan->total_tagihan_formatted }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($tagihan->isLunas())
                <div class="alert alert-success mt-4 d-flex align-items-center gap-3 mb-0">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                    <div>
                        <div style="font-weight:600;">Tagihan Telah Lunas</div>
                        <div style="font-size:.8rem;">Dibayar pada: {{ $tagihan->tanggal_lunas->format('d F Y') }}</div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-wallet2" style="color:#fcd34d;"></i>
                <span>Verifikasi Pembayaran</span>
            </div>
            <div class="card-body">
                @if(!$tagihan->buktiTransfer)
                    <div class="text-center py-5">
                        <i class="bi bi-cash-stack d-block mb-3" style="font-size:3rem;color:#334155;"></i>
                        <h5 style="color:#94a3b8;">Belum Ada Bukti Pembayaran</h5>
                        <p style="font-size:.85rem;color:#64748b;">Penghuni belum mengunggah bukti transfer untuk tagihan ini.</p>
                    </div>
                @else
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span style="font-weight:600;">Bukti Transfer</span>
                            <span style="font-size:.8rem;color:#94a3b8;">Diunggah: {{ $tagihan->buktiTransfer->tanggal_upload->format('d M Y') }}</span>
                        </div>
                        
                        @if($tagihan->buktiTransfer->isImage())
                            <div style="border-radius:10px;overflow:hidden;border:1px solid var(--border);position:relative;">
                                <img src="{{ $tagihan->buktiTransfer->url_bukti }}" alt="Bukti Transfer" class="w-100">
                                <a href="{{ $tagihan->buktiTransfer->url_bukti }}" target="_blank" class="btn btn-sm btn-primary" style="position:absolute;bottom:10px;right:10px;opacity:0.9;">
                                    <i class="bi bi-arrows-fullscreen"></i> Perbesar
                                </a>
                            </div>
                        @else
                            <div class="p-4 text-center" style="background:rgba(255,255,255,0.05);border-radius:10px;border:1px dashed var(--border);">
                                <i class="bi bi-file-earmark-pdf text-danger fs-1 mb-2"></i>
                                <div class="mb-3">Format PDF</div>
                                <a href="{{ $tagihan->buktiTransfer->url_bukti }}" target="_blank" class="btn btn-sm btn-outline-light">
                                    <i class="bi bi-download me-1"></i> Unduh / Lihat File
                                </a>
                            </div>
                        @endif
                    </div>

                    @if($tagihan->isMenungguVerifikasi())
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.tagihan.verifikasi', $tagihan) }}" method="POST" class="flex-grow-1">
                            @csrf
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Verifikasi pembayaran ini? Status akan menjadi Lunas.')">
                                <i class="bi bi-check-circle me-1"></i> Terima Pembayaran
                            </button>
                        </form>
                        <form action="{{ route('admin.tagihan.tolak', $tagihan) }}" method="POST" class="flex-grow-1">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Tolak pembayaran ini? Bukti transfer akan dihapus dan status kembali ke Belum Lunas.')">
                                <i class="bi bi-x-circle me-1"></i> Tolak
                            </button>
                        </form>
                    </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
