@extends('layouts.app')

@section('title', 'Detail Kamar ' . $kamar->nomor_kamar)
@section('page-title', 'Detail Kamar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.kamar.index') }}" style="color: #606c38; font-weight: 500;">Data Kamar</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row g-4">
    {{-- Info Kamar --}}
    <div class="col-lg-5">
        <div class="card" style="border: 1px solid rgba(96, 108, 56, 0.15); box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
            <div class="card-header d-flex align-items-center justify-content-between" style="background: rgba(244, 245, 240, 0.6); border-bottom: 1px solid rgba(96, 108, 56, 0.1);">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-door-open-fill" style="color: #606c38; font-size: 1.1rem;"></i>
                    <span style="font-weight: 600; color: #283618;">Info Kamar</span>
                </div>
                <a href="{{ route('admin.kamar.edit', $kamar) }}" class="btn btn-sm"
                   style="background: #f4f5f0; color: #606c38; border: 1px solid #606c38; font-weight: 500; transition: all 0.2s;">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            </div>
            <div class="card-body" style="background: #ffffff;">
                <div class="text-center mb-4">
                    <div style="width:80px;height:80px;border-radius:24px;background:linear-gradient(135deg, #dda15e, #606c38);display:flex;align-items:center;justify-content:center;font-size:2rem;margin:0 auto;box-shadow: 0 4px 10px rgba(96, 108, 56, 0.2);">🚪</div>
                    <h4 class="mt-3 mb-1" style="color: #283618; font-weight: 700;">Kamar {{ $kamar->nomor_kamar }}</h4>
                    @if($kamar->status_kamar === 'Kosong')
                        <span class="badge" style="background-color: #e9edc9; color: #283618; border: 1px solid rgba(96,108,56,0.3); font-weight: 600; padding: 0.45rem 0.85rem;">Kosong</span>
                    @else
                        <span class="badge" style="background-color: #ffa8a8; color: #842020; border: 1px solid rgba(132,32,32,0.3); font-weight: 600; padding: 0.45rem 0.85rem;">Terisi</span>
                    @endif
                </div>

                <div class="d-flex flex-column gap-3">
                    <div style="background: #f4f5f0; border: 1px solid rgba(96, 108, 56, 0.1); border-radius:12px; padding:1.25rem;">
                        <div style="font-size:.75rem;color:#606c38;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Harga Dasar</div>
                        <div style="font-size:1.6rem;font-weight:800;color:#283618;margin-top:.25rem;">{{ $kamar->harga_dasar_formatted }}</div>
                        <div style="font-size:.75rem;color:#6c757d;">per bulan</div>
                    </div>

                    @if($kamar->deskripsi)
                    <div>
                        <div style="font-size:.75rem;color:#606c38;font-weight:700;letter-spacing:.05em;margin-bottom:.5rem;">DESKRIPSI</div>
                        <p style="font-size:.875rem;color:#495057;line-height:1.6; background: #fafafa; padding: 0.75rem 1rem; border-radius: 8px;">{{ $kamar->deskripsi }}</p>
                    </div>
                    @endif

                    @if($kamar->penghuni)
                    <div style="background: rgba(221, 161, 94, 0.08); border: 1px solid rgba(221, 161, 94, 0.3); border-radius:12px; padding:1.25rem;">
                        <div style="font-size:.75rem;color:#b07d42;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;">PENGHUNI AKTIF</div>
                        <div style="font-weight:700; color: #283618;">{{ $kamar->penghuni->nama }}</div>
                        <div style="font-size:.85rem;color:#6c757d; margin-top: 0.25rem;"><i class="bi bi-telephone me-1"></i> {{ $kamar->penghuni->nomor_hp }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Foto Fasilitas --}}
    <div class="col-lg-7">
        <div class="card" style="border: 1px solid rgba(96, 108, 56, 0.15); box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
            <div class="card-header d-flex align-items-center justify-content-between" style="background: rgba(244, 245, 240, 0.6); border-bottom: 1px solid rgba(96, 108, 56, 0.1);">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-images" style="color: #606c38; font-size: 1.1rem;"></i>
                    <span style="font-weight: 600; color: #283618;">Foto Fasilitas</span>
                    <span class="badge" style="background: #606c38; color: #ffffff; border-radius: 6px; font-weight: 600;">{{ $kamar->fotoFasilitas->count() }}</span>
                </div>
                <button class="btn btn-sm text-white" style="background: #606c38; border: 1px solid #283618; font-weight: 500; transition: all 0.2s;"
                        data-bs-toggle="modal" data-bs-target="#uploadFotoModal">
                    <i class="bi bi-cloud-upload me-1"></i> Upload Foto
                </button>
            </div>
            <div class="card-body" style="background: #ffffff;">
                @if($kamar->fotoFasilitas->isEmpty())
                    <div class="text-center py-5" style="color:#6c757d; background: #fafafa; border-radius: 12px; border: 2px dashed rgba(96, 108, 56, 0.15);">
                        <i class="bi bi-image-fill fs-1 d-block mb-2" style="color: #a3b18a;"></i>
                        Belum ada foto fasilitas
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($kamar->fotoFasilitas as $foto)
                        <div class="col-6 col-md-4">
                            <div style="position:relative;border-radius:12px;overflow:hidden;aspect-ratio:4/3; box-shadow: 0 3px 8px rgba(0,0,0,0.08);">
                                <img src="{{ $foto->url_foto }}" alt="{{ $foto->nama_foto }}"
                                     class="w-100 h-100" style="object-fit:cover;">
                                <div style="position:absolute;inset:0;background:rgba(0,0,0,0);transition:.2s;" class="foto-overlay d-flex align-items-center justify-content-center gap-2">
                                    <a href="{{ $foto->url_foto }}" target="_blank"
                                       class="btn btn-sm btn-light" style="opacity:0;transition:.2s; border-radius: 8px;" id="btn-view-foto-{{ $foto->id }}">
                                        <i class="bi bi-eye" style="color: #283618;"></i>
                                    </a>
                                    <form action="{{ route('admin.kamar.foto.hapus', $foto) }}" method="POST"
                                          onsubmit="return confirm('Hapus foto ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                style="opacity:0;transition:.2s; border-radius: 8px;" id="btn-del-foto-{{ $foto->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                <div style="position:absolute;bottom:0;left:0;right:0;padding:.5rem .75rem;background:linear-gradient(transparent,rgba(0,0,0,0.75));font-size:.75rem;color:#fff; font-weight: 400;">
                                    {{ Str::limit($foto->nama_foto, 20) }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Upload Foto Modal --}}
<div class="modal fade" id="uploadFotoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header text-white" style="background: #283618;">
                <h5 class="modal-title" style="font-weight: 600;"><i class="bi bi-cloud-upload me-2"></i>Upload Foto Fasilitas</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.kamar.foto.upload', $kamar) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="background: #ffffff; padding: 1.75rem;">
                    <div class="mb-3">
                        <label class="form-label" style="color: #283618; font-weight: 600;">Pilih Foto <span class="text-muted" style="font-size: 0.8rem; font-weight: 400;">(bisa sekaligus banyak)</span></label>
                        <input type="file" class="form-control" name="foto[]" id="fotoInput"
                               style="border: 1px solid rgba(96, 108, 56, 0.25); border-radius: 8px; padding: 0.5rem;"
                               accept="image/jpeg,image/png,image/webp" multiple required>
                        <div class="form-text mt-2" style="color:#6c757d; font-size: 0.75rem;">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB per berkas foto.</div>
                    </div>
                    <div id="previewContainer" class="row g-2 mt-2"></div>
                </div>
                <div class="modal-footer" style="background: #f4f5f0; border-top: 1px solid rgba(96, 108, 56, 0.08);">
                    <button type="button" class="btn btn-sm" data-bs-dismiss="modal"
                            style="background:#ffffff; border:1px solid #ced4da; color:#495057; font-weight: 500; border-radius: 6px; padding: 0.4rem 1rem;">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-sm text-white" style="background: #606c38; border: 1px solid #283618; font-weight: 500; border-radius: 6px; padding: 0.4rem 1rem;">
                        <i class="bi bi-upload me-1"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .foto-overlay:hover { background: rgba(40, 54, 24, 0.6) !important; }
    .foto-overlay:hover .btn { opacity: 1 !important; }
    .btn:hover { filter: brightness(0.9); }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('fotoInput')?.addEventListener('change', function() {
        const container = document.getElementById('previewContainer');
        container.innerHTML = '';
        Array.from(this.files).forEach(file => {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = e => {
                container.innerHTML += `
                    <div class="col-4">
                        <img src="${e.target.result}" class="w-100" style="border-radius:8px;aspect-ratio:4/3;object-fit:cover;box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    </div>`;
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush