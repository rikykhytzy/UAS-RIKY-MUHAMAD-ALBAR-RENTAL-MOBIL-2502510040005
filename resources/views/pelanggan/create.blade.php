@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')
{{-- Header & Navigasi --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                  style="background: rgba(37, 99, 235, 0.12); color: #1d4ed8;">
                <i class="bi bi-person-plus-fill me-1"></i> New Customer CRM
            </span>
        </div>
        <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em;">Tambah Pelanggan</h4>
        <small class="text-secondary">Daftarkan penyewa baru beserta kontak aktif, nomor KTP, alamat, dan catatan</small>
    </div>

    <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary rounded-3 px-3 py-2 fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-4 align-items-start">
    {{-- Form Tambah --}}
    <div class="col-lg-8">
        <div class="saas-card overflow-hidden">
            <div class="p-4 bg-white border-bottom border-light-subtle d-flex align-items-center gap-2.5">
                <span class="rounded-3 d-grid"
                      style="width: 38px; height: 38px; place-items: center; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                    <i class="bi bi-person-vcard fs-5"></i>
                </span>
                <div>
                    <div class="fw-bold">Profil &amp; Verifikasi Penyewa</div>
                    <div class="small text-secondary">Kode pelanggan dibuat otomatis; pastikan data identitas sesuai KTP</div>
                </div>
            </div>

            <form action="{{ route('pelanggan.store') }}" method="POST" class="p-4 p-md-5">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="kode_pelanggan" class="form-label small fw-semibold">
                            Kode Pelanggan <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-upc-scan text-secondary"></i></span>
                            <input type="text"
                                   id="kode_pelanggan"
                                   name="kode_pelanggan"
                                   class="form-control bg-light border-start-0 text-uppercase @error('kode_pelanggan') is-invalid @enderror"
                                   value="{{ old('kode_pelanggan', $nextKode ?? 'PLG001') }}"
                                   placeholder="PLG001"
                                   readonly
                                   required>
                        </div>
                        <div class="form-text small">Digenerate otomatis &amp; divalidasi ulang saat simpan.</div>
                        @error('kode_pelanggan')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nama" class="form-label small fw-semibold">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-secondary"></i></span>
                            <input type="text"
                                   id="nama"
                                   name="nama"
                                   class="form-control bg-light border-start-0 @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}"
                                   placeholder="Contoh: Riky Muhamad Albar"
                                   required>
                        </div>
                        @error('nama')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="no_hp" class="form-label small fw-semibold">
                            No. HP <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone text-secondary"></i></span>
                            <input type="text"
                                   id="no_hp"
                                   name="no_hp"
                                   class="form-control bg-light border-start-0 @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp') }}"
                                   placeholder="081234567890"
                                   required>
                        </div>
                        @error('no_hp')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="no_ktp" class="form-label small fw-semibold">
                            No. KTP <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-card-heading text-secondary"></i></span>
                            <input type="text"
                                   id="no_ktp"
                                   name="no_ktp"
                                   class="form-control bg-light border-start-0 font-monospace @error('no_ktp') is-invalid @enderror"
                                   value="{{ old('no_ktp') }}"
                                   placeholder="3206xxxxxxxxxxxx"
                                   required>
                        </div>
                        @error('no_ktp')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label small fw-semibold">
                        Alamat <span class="text-danger">*</span>
                    </label>
                    <textarea id="alamat"
                              name="alamat"
                              rows="3"
                              class="form-control bg-light @error('alamat') is-invalid @enderror"
                              placeholder="Alamat domisili lengkap penyewa"
                              required>{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="keterangan" class="form-label small fw-semibold">Keterangan</label>
                    <input type="text"
                           id="keterangan"
                           name="keterangan"
                           class="form-control bg-light @error('keterangan') is-invalid @enderror"
                           value="{{ old('keterangan') }}"
                           placeholder="Catatan tambahan (opsional), misal: pelanggan tetap">
                    @error('keterangan')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex flex-wrap gap-2 pt-2">
                    <button type="submit"
                            class="btn text-white fw-semibold px-4 py-2.5 rounded-3 shadow-sm"
                            style="background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%); border: none;">
                        <i class="bi bi-check2-circle me-1"></i> Simpan
                    </button>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-light border fw-semibold px-4 py-2.5 rounded-3">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Preview Kartu Pelanggan Realtime --}}
    <div class="col-lg-4">
        <div class="saas-card p-4 text-white mb-3"
             style="background: linear-gradient(155deg, #0f172a 0%, #1d4ed8 70%, #0284c7 100%);">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle d-grid fw-bold fs-5 flex-shrink-0" id="previewAvatar"
                     style="width: 48px; height: 48px; place-items: center; background: rgba(255,255,255,0.18); color: #fff;">
                    ?
                </div>
                <div class="min-w-0">
                    <span class="badge rounded-pill font-monospace mb-1" id="previewKode"
                          style="background: rgba(255,255,255,0.16); color: #e0f2fe;">
                        {{ old('kode_pelanggan', $nextKode ?? 'PLG001') }}
                    </span>
                    <div class="fw-bold fs-6 text-truncate" id="previewNama">Nama Pelanggan</div>
                </div>
            </div>

            <div class="border-top border-white border-opacity-15 pt-3 small">
                <div class="mb-2">
                    <span class="text-white-50 d-block">Kontak</span>
                    <span class="fw-semibold" id="previewHp">-</span>
                </div>
                <div class="mb-2">
                    <span class="text-white-50 d-block">No. KTP</span>
                    <span class="fw-semibold font-monospace" id="previewKtp">-</span>
                </div>
                <div>
                    <span class="text-white-50 d-block">Alamat</span>
                    <span class="text-white-50" id="previewAlamat">Belum diisi</span>
                </div>
            </div>
        </div>

        <div class="saas-card p-4 small text-secondary">
            <div class="fw-bold text-dark mb-2"><i class="bi bi-shield-check text-primary me-1"></i> Checklist Verifikasi</div>
            <ul class="mb-0 ps-3">
                <li class="mb-1"><strong>Kode Pelanggan</strong> dibuat otomatis dari urutan terakhir di database.</li>
                <li class="mb-1">Pastikan <strong>No. KTP</strong> unik agar tidak gagal validasi.</li>
                <li>Simpan nomor WhatsApp/HP aktif untuk konfirmasi pengambilan &amp; pengembalian unit.</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const elKode = document.getElementById('kode_pelanggan');
    const elNama = document.getElementById('nama');
    const elHp = document.getElementById('no_hp');
    const elKtp = document.getElementById('no_ktp');
    const elAlamat = document.getElementById('alamat');

    const prevAvatar = document.getElementById('previewAvatar');
    const prevKode = document.getElementById('previewKode');
    const prevNama = document.getElementById('previewNama');
    const prevHp = document.getElementById('previewHp');
    const prevKtp = document.getElementById('previewKtp');
    const prevAlamat = document.getElementById('previewAlamat');

    function syncCreatePelangganPreview() {
        const nama = (elNama?.value || '').trim();
        prevAvatar.textContent = nama ? nama.charAt(0).toUpperCase() : '?';
        prevKode.textContent = (elKode?.value || 'PLG001').toUpperCase();
        prevNama.textContent = nama || 'Nama Pelanggan';
        prevHp.textContent = elHp?.value || '-';
        prevKtp.textContent = elKtp?.value || '-';
        prevAlamat.textContent = elAlamat?.value || 'Belum diisi';
    }

    [elKode, elNama, elHp, elKtp, elAlamat].forEach((el) => {
        el?.addEventListener('input', syncCreatePelangganPreview);
    });
    syncCreatePelangganPreview();
</script>
@endpush