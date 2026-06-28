@extends('layouts.app')

@section('title', 'Buat Tagihan')
@section('page-title', 'Buat Tagihan Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.tagihan.index') }}" style="color:#818cf8;">Manajemen Tagihan</a></li>
    <li class="breadcrumb-item active">Buat Tagihan</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-receipt" style="color:#6ee7b7;"></i>
                <span>Form Buat Tagihan</span>
            </div>
            <div class="card-body">
                <div class="alert alert-info d-flex gap-2 align-items-start mb-4" style="font-size:.875rem;">
                    <i class="bi bi-info-circle-fill mt-1"></i>
                    <div>
                        <strong>Catatan:</strong> Harga dasar kamar dan total biaya alat tambahan akan dihitung secara otomatis berdasarkan data penghuni yang dipilih.
                    </div>
                </div>

                <form action="{{ route('admin.tagihan.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Penghuni <span class="text-danger">*</span></label>
                        <select class="form-select @error('penghuni_id') is-invalid @enderror" name="penghuni_id" required>
                            <option value="">-- Pilih Penghuni --</option>
                            @foreach($penghuni as $p)
                                <option value="{{ $p->id }}" {{ old('penghuni_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }} (Kamar {{ $p->kamar->nomor_kamar }})
                                </option>
                            @endforeach
                        </select>
                        @error('penghuni_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Bulan <span class="text-danger">*</span></label>
                            <select class="form-select @error('bulan') is-invalid @enderror" name="bulan" required>
                                <option value="">-- Pilih Bulan --</option>
                                @foreach($bulanList as $bulan)
                                    <option value="{{ $bulan }}" {{ old('bulan', $bulanList[date('n')-1]) == $bulan ? 'selected' : '' }}>
                                        {{ $bulan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('bulan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tahun <span class="text-danger">*</span></label>
                            <select class="form-select @error('tahun') is-invalid @enderror" name="tahun" required>
                                <option value="">-- Pilih Tahun --</option>
                                @foreach($tahunList as $tahun)
                                    <option value="{{ $tahun }}" {{ old('tahun', date('Y')) == $tahun ? 'selected' : '' }}>
                                        {{ $tahun }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Buat Tagihan
                        </button>
                        <a href="{{ route('admin.tagihan.index') }}" class="btn btn-sm"
                           style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);color:#94a3b8;">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
