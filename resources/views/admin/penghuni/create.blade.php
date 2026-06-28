@extends('layouts.app')

@section('title', 'Tambah Penghuni')
@section('page-title', 'Tambah Penghuni Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.penghuni.index') }}" style="color:#818cf8;">Data Penghuni</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-person-plus-fill" style="color:#67e8f9;"></i>
                <span>Form Tambah Penghuni</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.penghuni.store') }}" method="POST" id="penghuniForm">
                    @csrf

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Akun User <span class="text-danger">*</span></label>
                            <select class="form-select @error('user_id') is-invalid @enderror" name="user_id" required>
                                <option value="">-- Pilih User --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kamar <span class="text-danger">*</span></label>
                            <select class="form-select @error('kamar_id') is-invalid @enderror" name="kamar_id" required>
                                <option value="">-- Pilih Kamar --</option>
                                @foreach($kamar as $k)
                                    <option value="{{ $k->id }}" {{ old('kamar_id') == $k->id ? 'selected' : '' }}>
                                        Kamar {{ $k->nomor_kamar }} - {{ 'Rp '.number_format($k->harga_dasar,0,',','.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kamar_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   name="nama" value="{{ old('nama') }}" placeholder="Nama penghuni" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor HP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nomor_hp') is-invalid @enderror"
                                   name="nomor_hp" value="{{ old('nomor_hp') }}" placeholder="08xx-xxxx-xxxx" required>
                            @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror"
                                   name="tanggal_masuk" value="{{ old('tanggal_masuk') }}" required>
                            @error('tanggal_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat Asal <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror"
                                      name="alamat" rows="2" placeholder="Alamat asal penghuni" required>{{ old('alamat') }}</textarea>
                            @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- ─── Alat Tambahan ─────────────── --}}
                    <div class="card mb-4" style="background:rgba(255,255,255,0.03);border-color:rgba(255,255,255,0.08);">
                        <div class="card-header d-flex align-items-center justify-content-between" style="background:transparent;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-plug-fill" style="color:#fcd34d;"></i>
                                <span style="font-weight:600;">Alat Elektronik Tambahan</span>
                                <span style="font-size:.75rem;color:#64748b;">(Opsional)</span>
                            </div>
                            <button type="button" class="btn btn-sm" id="addAlatBtn"
                                    style="background:rgba(245,158,11,0.15);color:#fcd34d;border:1px solid rgba(245,158,11,0.2);">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Alat
                            </button>
                        </div>
                        <div class="card-body" id="alatContainer">
                            <div id="emptyAlatMsg" class="text-center py-3" style="color:#64748b;font-size:.875rem;">
                                <i class="bi bi-plug fs-4 d-block mb-1"></i>
                                Belum ada alat tambahan
                            </div>
                        </div>
                        <div class="card-footer" style="background:transparent;border-top:1px solid rgba(255,255,255,0.06);">
                            <div class="d-flex justify-content-between align-items-center">
                                <span style="font-size:.875rem;color:#94a3b8;">Total Biaya Alat:</span>
                                <span id="totalAlatDisplay" style="font-weight:700;color:#6ee7b7;">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Simpan Penghuni
                        </button>
                        <a href="{{ route('admin.penghuni.index') }}" class="btn btn-sm"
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

@push('scripts')
<script>
let alatIndex = 0;

function formatRupiah(angka) {
    return 'Rp ' + parseInt(angka || 0).toLocaleString('id-ID');
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.alat-biaya').forEach(input => {
        total += parseInt(input.value || 0);
    });
    document.getElementById('totalAlatDisplay').textContent = formatRupiah(total);
}

function addAlatRow(nama = '', biaya = '') {
    const container = document.getElementById('alatContainer');
    const emptyMsg  = document.getElementById('emptyAlatMsg');
    if (emptyMsg) emptyMsg.style.display = 'none';

    const row = document.createElement('div');
    row.className = 'row g-2 align-items-center mb-2 alat-row';
    row.innerHTML = `
        <div class="col">
            <input type="text" class="form-control form-control-sm"
                   name="alat_tambahan[${alatIndex}][nama]"
                   placeholder="Nama alat (contoh: Rice Cooker)" value="${nama}" required>
        </div>
        <div class="col-auto" style="min-width:160px;">
            <div class="input-group input-group-sm">
                <span class="input-group-text">Rp</span>
                <input type="number" class="form-control form-control-sm alat-biaya"
                       name="alat_tambahan[${alatIndex}][biaya]"
                       placeholder="50000" value="${biaya}" min="0" oninput="updateTotal()" required>
            </div>
        </div>
        <div class="col-auto">
            <button type="button" class="btn btn-sm" onclick="removeAlat(this)"
                    style="background:rgba(239,68,68,0.15);color:#fca5a5;border:1px solid rgba(239,68,68,0.2);">
                <i class="bi bi-trash"></i>
            </button>
        </div>`;
    container.appendChild(row);
    alatIndex++;
    updateTotal();
}

function removeAlat(btn) {
    btn.closest('.alat-row').remove();
    const rows = document.querySelectorAll('.alat-row');
    if (rows.length === 0) {
        document.getElementById('emptyAlatMsg').style.display = 'block';
    }
    updateTotal();
}

document.getElementById('addAlatBtn').addEventListener('click', () => addAlatRow());

// Pre-fill jika ada old input
const oldAlat = @json(old('alat_tambahan', []));

if (Array.isArray(oldAlat)) {
    oldAlat.forEach(function(alat) {
        addAlatRow(alat.nama || '', alat.biaya || 0);
    });
}
</script>
@endpush
