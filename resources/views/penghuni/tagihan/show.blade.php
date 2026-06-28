@extends('layouts.app')

@section('title', 'Detail Tagihan')
@section('page-title', 'Detail Tagihan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('penghuni.tagihan.index') }}" style="color:#818cf8;">Tagihan Saya</a></li>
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
                    <div class="col-6">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;margin-bottom:.25rem;">PERIODE</div>
                        <div style="font-size:1.2rem;font-weight:700;color:#e2e8f0;">{{ $tagihan->bulan }} {{ $tagihan->tahun }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;margin-bottom:.25rem;">KAMAR</div>
                        <div style="font-size:1.2rem;font-weight:700;color:#e2e8f0;">No. {{ $tagihan->penghuni->kamar->nomor_kamar }}</div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless table-sm mb-0">
                        <tbody style="border-top: 1px dashed var(--border); border-bottom: 1px dashed var(--border);">
                            <tr>
                                <td class="py-2" style="color:#94a3b8;">Harga Dasar Kamar</td>
                                <td class="text-end py-2" style="font-weight:500;">{{ $tagihan->harga_dasar_formatted }}</td>
                            </tr>
                            @if($tagihan->total_biaya_alat > 0)
                            <tr>
                                <td class="py-2" style="color:#94a3b8;">
                                    Total Biaya Alat Tambahan<br>
                                    <small style="color:#64748b;">({{ count($tagihan->penghuni->alat_tambahan) }} alat)</small>
                                </td>
                                <td class="text-end py-2" style="font-weight:500;">{{ $tagihan->total_biaya_alat_formatted }}</td>
                            </tr>
                            @endif
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="pt-3" style="font-weight:600;font-size:1.1rem;">Total Tagihan</td>
                                <td class="text-end pt-3" style="font-weight:700;font-size:1.5rem;color:#6ee7b7;">{{ $tagihan->total_tagihan_formatted }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($tagihan->isLunas())
                <div class="alert alert-success mt-4 d-flex align-items-center justify-content-between mb-0">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                        <div>
                            <div style="font-weight:600;">Lunas</div>
                            <div style="font-size:.8rem;">Dibayar pada: {{ $tagihan->tanggal_lunas->format('d F Y') }}</div>
                        </div>
                    </div>
                    <a href="{{ route('penghuni.tagihan.kuitansi', $tagihan) }}" class="btn btn-sm btn-success">
                        <i class="bi bi-download me-1"></i> Unduh PDF
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-credit-card-fill" style="color:#fcd34d;"></i>
                <span>Pembayaran</span>
            </div>
            <div class="card-body">
                @if($tagihan->isBelumLunas())
                    <div class="alert alert-info d-flex gap-2 mb-4" style="font-size:.85rem;">
                        <i class="bi bi-info-circle-fill mt-1"></i>
                        <div>
                            Silakan lakukan transfer ke rekening berikut, lalu unggah bukti transfer.
                            <br><br>
                            <strong>BCA: 1234567890 (a.n Bapak Kos)</strong>
                        </div>
                    </div>

                    <form action="{{ route('penghuni.tagihan.bukti', $tagihan) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" style="font-weight:600;">Unggah Bukti Transfer <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('file_bukti') is-invalid @enderror" name="file_bukti" required accept=".jpg,.jpeg,.png,.pdf">
                            <div class="form-text" style="color:#64748b;">Format: JPG, PNG, PDF. Maks 2 MB.</div>
                            @error('file_bukti') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-upload me-1"></i> Kirim Bukti Pembayaran
                        </button>
                    </form>

                @elseif($tagihan->isMenungguVerifikasi() || $tagihan->isLunas())
                    <div class="text-center mb-4">
                        @if($tagihan->isMenungguVerifikasi())
                            <i class="bi bi-clock-history d-block mb-2" style="font-size:3rem;color:#fcd34d;"></i>
                            <h5 style="color:#fcd34d;">Menunggu Verifikasi Admin</h5>
                            <p style="font-size:.85rem;color:#94a3b8;">Bukti pembayaran Anda sedang dicek oleh admin.</p>
                        @else
                            <i class="bi bi-check-circle-fill d-block mb-2" style="font-size:3rem;color:#6ee7b7;"></i>
                            <h5 style="color:#6ee7b7;">Pembayaran Diterima</h5>
                        @endif
                    </div>
                    
                    <div class="mt-4">
                        <div style="font-size:.75rem;color:#94a3b8;font-weight:600;margin-bottom:.5rem;">BUKTI TRANSFER ANDA</div>
                        @if($tagihan->buktiTransfer->isImage())
                            <div style="border-radius:10px;overflow:hidden;border:1px solid var(--border);">
                                <img src="{{ $tagihan->buktiTransfer->url_bukti }}" alt="Bukti Transfer" class="w-100">
                            </div>
                        @else
                            <div class="p-3 text-center" style="background:rgba(255,255,255,0.05);border-radius:10px;border:1px dashed var(--border);">
                                <i class="bi bi-file-earmark-pdf text-danger fs-2 mb-2"></i>
                                <div class="mb-2" style="font-size:.85rem;">Format PDF</div>
                                <a href="{{ $tagihan->buktiTransfer->url_bukti }}" target="_blank" class="btn btn-sm btn-outline-light">
                                    <i class="bi bi-eye me-1"></i> Lihat File
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
