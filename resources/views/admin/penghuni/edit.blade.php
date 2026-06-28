@extends('layouts.app')

@section('title', 'Edit Penghuni')
@section('page-title', 'Edit Data Penghuni')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.penghuni.index') }}" style="color:#818cf8;">Data Penghuni</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-pencil-fill" style="color:#fcd34d;"></i>
                <span>Edit Data: <span style="color:#818cf8;">{{ $penghuni->nama }}</span></span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.penghuni.update', $penghuni) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Akun User</label>
                            <input type="text" class="form-control" value="{{ $penghuni->user->name }} ({{ $penghuni->user->email }})" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kamar <span class="text-danger">*</span></label>
                            <select class="form-select @error('kamar_id') is-invalid @enderror" name="kamar_id" required>
                                @foreach($kamar as $k)
                                    <option value="{{ $k->id }}" {{ old('kamar_id', $penghuni->kamar_id) == $k->id ? 'selected' : '' }}>
                                        Kamar {{ $k->nomor_kamar }} - {{ 'Rp '.number_format($k->harga_dasar,0,',','.') }}
                                        {{ $k->status_kamar === 'Terisi' && $k->id != $penghuni->kamar_id ? '(Terisi)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kamar_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   name="nama" value="{{ old('nama', $penghuni->nama) }}" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor HP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nomor_hp') is-invalid @enderror"
                                   name="nomor_hp" value="{{ old('nomor_hp', $penghuni->nomor_hp) }}" required>
                            @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror"
                                   name="tanggal_masuk" value="{{ old('tanggal_masuk', $penghuni->tanggal_masuk->format('Y-m-d')) }}" required>
                            @error('tanggal_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror"
                                      name="alamat" rows="2" required>{{ old('alamat', $penghuni->alamat) }}</textarea>
                            @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Alat Tambahan --}}
                    <div class="card mb-4" style="background:rgba(255,255,255,0.03);border-color:rgba(255,255,255,0.08);">
                        <div class="card-header d-flex align-items-center justify-content-between" style="background:transparent;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-plug-fill" style="color:#fcd34d;"></i>
                                <span style="font-weight:600;">Alat Elektronik Tambahan</span>
                            </div>
                            <button type="button" class="btn btn-sm" id="addAlatBtn"
                                    style="background:rgba(245,158,11,0.15);color:#fcd34d;border:1px solid rgba(245,158,11,0.2);">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Alat
                            </button>
                        </div>
                        <div class="card-body" id="alatContainer">
                            <div id="emptyAlatMsg" class="text-center py-3" style="color:#64748b;font-size:.875rem;display:none;">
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
                            <i class="bi bi-check-lg me-1"></i> Perbarui Data
                        </button>
                        <a href="{{ route('admin.penghuni.show', $penghuni) }}" class="btn btn-sm"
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
function formatRupiah(a) { return 'Rp ' + parseInt(a||0).toLocaleString('id-ID'); }
function updateTotal() {
    let t = 0;
    document.querySelectorAll('.alat-biaya').forEach(i => t += parseInt(i.value||0));
    document.getElementById('totalAlatDisplay').textContent = formatRupiah(t);
}
function addAlatRow(nama='', biaya='') {
    document.getElementById('emptyAlatMsg').style.display = 'none';
    const container = document.getElementById('alatContainer');
    const row = document.createElement('div');
    row.className = 'row g-2 align-items-center mb-2 alat-row';
    row.innerHTML = `
        <div class="col"><input type="text" class="form-control form-control-sm" name="alat_tambahan[${alatIndex}][nama]" placeholder="Nama alat" value="${nama}" required></div>
        <div class="col-auto" style="min-width:160px;"><div class="input-group input-group-sm"><span class="input-group-text">Rp</span><input type="number" class="form-control form-control-sm alat-biaya" name="alat_tambahan[${alatIndex}][biaya]" placeholder="50000" value="${biaya}" min="0" oninput="updateTotal()" required></div></div>
        <div class="col-auto"><button type="button" class="btn btn-sm" onclick="removeAlat(this)" style="background:rgba(239,68,68,0.15);color:#fca5a5;border:1px solid rgba(239,68,68,0.2);"><i class="bi bi-trash"></i></button></div>`;
    container.appendChild(row);
    alatIndex++;
    updateTotal();
}
function removeAlat(btn) {
    btn.closest('.alat-row').remove();
    if (!document.querySelectorAll('.alat-row').length) document.getElementById('emptyAlatMsg').style.display='block';
    updateTotal();
}
document.getElementById('addAlatBtn').addEventListener('click', () => addAlatRow());

// Load existing data
const existingAlat = @json($penghuni->alat_tambahan ?? []);
existingAlat.forEach(a => addAlatRow(a.nama, a.biaya));
if (!existingAlat.length) document.getElementById('emptyAlatMsg').style.display='block';
</script>
@endpush
