@extends('layouts.app')

@section('title', 'Tambah Mobil')

@section('content')
{{-- Header & Navigasi --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                  style="background: rgba(37, 99, 235, 0.12); color: #1d4ed8;">
                <i class="bi bi-car-front-fill me-1"></i> New Fleet Unit
            </span>
        </div>
        <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em;">Tambah Mobil</h4>
        <small class="text-secondary">Daftarkan unit armada baru beserta identitas, tarif harian, dan status ketersediaan</small>
    </div>

    <a href="{{ route('mobil.index') }}" class="btn btn-outline-secondary rounded-3 px-3 py-2 fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-4 align-items-start">
    {{-- Form Utama --}}
    <div class="col-lg-8">
        <div class="saas-card overflow-hidden">
            <div class="p-4 bg-white border-bottom border-light-subtle d-flex align-items-center gap-2.5">
                <span class="rounded-3 d-grid"
                      style="width: 38px; height: 38px; place-items: center; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                    <i class="bi bi-plus-square fs-5"></i>
                </span>
                <div>
                    <div class="fw-bold">Informasi Unit Armada</div>
                    <div class="small text-secondary">Kode mobil dibuat otomatis; isi nomor polisi dan harga sewa per hari</div>
                </div>
            </div>

            <form action="{{ route('mobil.store') }}" method="POST" class="p-4 p-md-5">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="kode_mobil" class="form-label small fw-semibold">
                            Kode Mobil <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-upc-scan text-secondary"></i></span>
                            <input type="text"
                                   id="kode_mobil"
                                   name="kode_mobil"
                                   class="form-control bg-light border-start-0 text-uppercase @error('kode_mobil') is-invalid @enderror"
                                   value="{{ old('kode_mobil', $nextKode ?? 'MBL001') }}"
                                   placeholder="MBL001"
                                   readonly
                                   required>
                        </div>
                        <div class="form-text small">Digenerate otomatis &amp; divalidasi ulang saat simpan.</div>
                        @error('kode_mobil')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="no_polisi" class="form-label small fw-semibold">
                            No. Polisi <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-credit-card-2-front text-secondary"></i></span>
                            <input type="text"
                                   id="no_polisi"
                                   name="no_polisi"
                                   class="form-control bg-light border-start-0 text-uppercase @error('no_polisi') is-invalid @enderror"
                                   value="{{ old('no_polisi') }}"
                                   placeholder="Z 1234 AB"
                                   required>
                        </div>
                        @error('no_polisi')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="merk" class="form-label small fw-semibold">
                            Merk <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="merk"
                               name="merk"
                               class="form-control bg-light @error('merk') is-invalid @enderror"
                               value="{{ old('merk') }}"
                               placeholder="Toyota"
                               required>
                        @error('merk')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="model" class="form-label small fw-semibold">
                            Model <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="model"
                               name="model"
                               class="form-control bg-light @error('model') is-invalid @enderror"
                               value="{{ old('model') }}"
                               placeholder="Avanza"
                               required>
                        @error('model')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="tahun" class="form-label small fw-semibold">
                            Tahun <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               id="tahun"
                               name="tahun"
                               min="1990"
                               max="{{ date('Y') + 1 }}"
                               class="form-control bg-light @error('tahun') is-invalid @enderror"
                               value="{{ old('tahun', date('Y')) }}"
                               required>
                        @error('tahun')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="harga_sewa_harian" class="form-label small fw-semibold">
                            Harga Sewa Harian <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-secondary small fw-semibold">Rp</span>
                            <input type="number"
                                   id="harga_sewa_harian"
                                   name="harga_sewa_harian"
                                   min="1"
                                   step="1000"
                                   class="form-control bg-light border-start-0 @error('harga_sewa_harian') is-invalid @enderror"
                                   value="{{ old('harga_sewa_harian') }}"
                                   placeholder="350000"
                                   required>
                        </div>
                        @error('harga_sewa_harian')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label small fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select id="status" name="status" class="form-select bg-light @error('status') is-invalid @enderror" required>
                            <option value="tersedia" {{ old('status', 'tersedia') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="disewa" {{ old('status') === 'disewa' ? 'selected' : '' }}>Disewa</option>
                        </select>
                        @error('status')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="keterangan" class="form-label small fw-semibold">Keterangan</label>
                    <input type="text"
                           id="keterangan"
                           name="keterangan"
                           class="form-control bg-light @error('keterangan') is-invalid @enderror"
                           value="{{ old('keterangan') }}"
                           placeholder="Kondisi / catatan mobil (misal: AC dingin, transmisi AT)">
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
                    <a href="{{ route('mobil.index') }}" class="btn btn-light border fw-semibold px-4 py-2.5 rounded-3">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Preview Kartu Unit --}}
    <div class="col-lg-4">
        <div class="saas-card p-4 text-white mb-3"
             style="background: linear-gradient(155deg, #0f172a 0%, #1d4ed8 70%, #0284c7 100%);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge rounded-pill px-3 py-1.5 font-monospace" id="previewKode"
                      style="background: rgba(255,255,255,0.16); color: #e0f2fe;">
                    {{ old('kode_mobil', $nextKode ?? 'MBL001') }}
                </span>
                <span class="badge rounded-pill px-2.5 py-1" id="previewStatus"
                      style="background: rgba(34, 197, 94, 0.25); color: #dcfce7;">
                    Tersedia
                </span>
            </div>

            <div class="fw-bold fs-5 mb-1" id="previewUnit">Merk &amp; Model</div>
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge rounded-pill font-monospace" id="previewPlat"
                      style="background: rgba(255,255,255,0.16); color: #fff;">NO. POLISI</span>
                <span class="small text-white-50" id="previewTahun">{{ date('Y') }}</span>
            </div>

            <div class="border-top border-white border-opacity-15 pt-3">
                <div class="small text-white-50">Tarif Sewa Harian</div>
                <div class="fs-4 fw-bold" id="previewHarga" style="font-variant-numeric: tabular-nums;">Rp 0</div>
            </div>
        </div>

        <div class="saas-card p-4 small text-secondary">
            <div class="fw-bold text-dark mb-2"><i class="bi bi-lightbulb text-primary me-1"></i> Tips Input</div>
            <ul class="mb-0 ps-3">
                <li class="mb-1"><strong>Kode Mobil</strong> dibuat otomatis dari urutan terakhir di database.</li>
                <li class="mb-1">Pastikan <strong>No. Polisi</strong> unik agar tidak gagal validasi.</li>
                <li>Unit berstatus <strong>Tersedia</strong> akan langsung muncul di form transaksi rental.</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const elKode = document.getElementById('kode_mobil');
    const elPlat = document.getElementById('no_polisi');
    const elMerk = document.getElementById('merk');
    const elModel = document.getElementById('model');
    const elTahun = document.getElementById('tahun');
    const elHarga = document.getElementById('harga_sewa_harian');
    const elStatus = document.getElementById('status');

    const prevKode = document.getElementById('previewKode');
    const prevPlat = document.getElementById('previewPlat');
    const prevUnit = document.getElementById('previewUnit');
    const prevTahun = document.getElementById('previewTahun');
    const prevHarga = document.getElementById('previewHarga');
    const prevStatus = document.getElementById('previewStatus');

    function syncMobilPreview() {
        prevKode.textContent = (elKode?.value || 'MBL001').toUpperCase();
        prevPlat.textContent = (elPlat?.value || 'NO. POLISI').toUpperCase();

        const unitName = [elMerk?.value, elModel?.value].filter(Boolean).join(' ');
        prevUnit.textContent = unitName || 'Merk & Model';
        prevTahun.textContent = elTahun?.value || '{{ date('Y') }}';

        const harga = Number(elHarga?.value || 0);
        prevHarga.textContent = 'Rp ' + harga.toLocaleString('id-ID');

        const isTersedia = elStatus?.value === 'tersedia';
        prevStatus.textContent = isTersedia ? 'Tersedia' : 'Disewa';
        prevStatus.style.background = isTersedia ? 'rgba(34, 197, 94, 0.25)' : 'rgba(245, 158, 11, 0.30)';
        prevStatus.style.color = isTersedia ? '#dcfce7' : '#fef3c7';
    }

    [elKode, elPlat, elMerk, elModel, elTahun, elHarga, elStatus].forEach((el) => {
        el?.addEventListener('input', syncMobilPreview);
        el?.addEventListener('change', syncMobilPreview);
    });
    syncMobilPreview();
</script>
@endpush