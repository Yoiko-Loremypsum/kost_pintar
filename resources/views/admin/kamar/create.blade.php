@extends('layouts.app')

@section('title', 'Tambah Kamar')
@section('page-title', 'Tambah Kamar Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.kamar.index') }}" style="color:#4ade80;">Data Kamar</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <!-- Header -->
            <div class="card-header py-4 px-5 d-flex align-items-center gap-3"
                 style="background: linear-gradient(135deg, #166534 0%, #4ade80 100%); color: white;">
                <i class="bi bi-plus-circle-fill fs-4"></i>
                <h5 class="mb-0 fw-semibold">Form Tambah Kamar Baru</h5>
            </div>

            <div class="card-body p-5">
                <form action="{{ route('admin.kamar.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="nomor_kamar" class="form-label fw-medium text-dark">
                            Nomor Kamar <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control shadow-sm border-light"
                               id="nomor_kamar" name="nomor_kamar" placeholder="Contoh: A101, B205"
                               value="{{ old('nomor_kamar') }}" required>
                        @error('nomor_kamar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="harga_dasar" class="form-label fw-medium text-dark">
                            Harga Dasar (Rp) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-white border-light text-secondary">Rp</span>
                            <input type="number" class="form-control border-light"
                                   id="harga_dasar" name="harga_dasar" placeholder="1500000"
                                   value="{{ old('harga_dasar') }}" min="0" required>
                        </div>
                        @error('harga_dasar')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status_kamar" class="form-label fw-medium text-dark">
                            Status Kamar <span class="text-danger">*</span>
                        </label>
                        <select class="form-select shadow-sm border-light"
                                id="status_kamar" name="status_kamar" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Kosong" {{ old('status_kamar') == 'Kosong' ? 'selected' : '' }}>Kosong</option>
                            <option value="Terisi" {{ old('status_kamar') == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                        </select>
                        @error('status_kamar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="deskripsi" class="form-label fw-medium text-dark">
                            Deskripsi Kamar
                        </label>
                        <textarea class="form-control shadow-sm border-light" 
                                  id="deskripsi" name="deskripsi" rows="5"
                                  placeholder="Jelaskan fasilitas, tipe tempat tidur, luas kamar, dll...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 pt-3">
                        <button type="submit" class="btn flex-fill btn-success py-3 fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-check-circle-fill"></i>
                            Simpan Kamar
                        </button>
                        
                        <a href="{{ route('admin.kamar.index') }}" 
                           class="btn flex-fill py-3 fw-medium border shadow-sm d-flex align-items-center justify-content-center gap-2"
                           style="color: #4b5563; background: #f8fafc; border-color: #e2e8f0;">
                            <i class="bi bi-arrow-left"></i>
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Optional subtle footer note -->
        <div class="text-center mt-4">
            <small class="text-muted">Semua field bertanda * wajib diisi</small>
        </div>
    </div>
</div>
@endsection