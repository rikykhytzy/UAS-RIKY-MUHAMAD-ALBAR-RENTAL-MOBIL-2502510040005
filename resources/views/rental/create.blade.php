@extends('layouts.app')

@section('title', 'Tambah Rental')

@section('content')
{{-- Header & Navigasi --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                  style="background: rgba(37, 99, 235, 0.12); color: #1d4ed8;">
                <i class="bi bi-plus-circle-fill me-1"></i> New Contract
            </span>
        </div>
        <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em;">Form Transaksi Rental Baru</h4>
        <small class="text-secondary">Pilih pelanggan, unit tersedia, petugas penanggung jawab, dan periode sewa</small>
    </div>

    <a href="{{ route('rental.index') }}" class="btn btn-outline-secondary rounded-3 px-3 py-2 fw-semibold">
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
                    <i class="bi bi-file-earmark-plus fs-5"></i>
                </span>
                <div>
                    <div class="fw-bold">Detail Kontrak Penyewaan</div>
                    <div class="small text-secondary">Pastikan tanggal kembali tidak lebih awal dari tanggal sewa</div>
                </div>
            </div>

            <form action="{{ route('rental.store') }}" method="POST" class="p-4 p-md-5">
                @csrf

                <div class="mb-4">
                    <label for="pelanggan_id" class="form-label small fw-semibold">
                        Pelanggan <span class="text-danger"></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-secondary"></i></span>
                        <select name="pelanggan_id" id="pelanggan_id" class="form-select bg-light border-start-0 @error('pelanggan_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($pelanggan as $p)
                                <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->kode_pelanggan }} - {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('pelanggan_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="mobil_id" class="form-label small fw-semibold">
                        Mobil (Tersedia) <span class="text-danger"></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-car-front text-secondary"></i></span>
                        <select name="mobil_id" id="mobil_id" class="form-select bg-light border-start-0 @error('mobil_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Mobil --</option>
                            @foreach ($mobil as $m)
                                <option value="{{ $m->id }}"
                                        data-harga="{{ $m->harga_sewa_harian ?? 0 }}"
                                        data-merk="{{ trim(($m->merk ?? '') . ' ' . ($m->model ?? '')) }}"
                                        data-plat="{{ $m->no_polisi ?? '-' }}"
                                        {{ old('mobil_id') == $m->id ? 'selected' : '' }}>
                                    {{ $m->merk }} {{ $m->model }} ({{ $m->no_polisi }}) - Rp {{ number_format($m->harga_sewa_harian, 0, ',', '.') }}/hari
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('mobil_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="user_id" class="form-label small fw-semibold">
                        Petugas <span class="text-danger"></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-check text-secondary"></i></span>
                        <select name="user_id" id="user_id" class="form-select bg-light border-start-0 @error('user_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Petugas --</option>
                            @foreach ($petugas as $u)
                                <option value="{{ $u->id }}" {{ old('user_id', auth()->id()) == $u->id ? 'selected' : '' }}>
                                    {{ $u->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('user_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="tanggal_sewa" class="form-label small fw-semibold">
                            Tanggal Sewa <span class="text-danger"></span>
                        </label>
                        <input type="date"
                               name="tanggal_sewa"
                               id="tanggal_sewa"
                               class="form-control bg-light @error('tanggal_sewa') is-invalid @enderror"
                               value="{{ old('tanggal_sewa', date('Y-m-d')) }}"
                               required>
                        @error('tanggal_sewa')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_kembali" class="form-label small fw-semibold">
                            Tanggal Kembali <span class="text-danger"></span>
                        </label>
                        <input type="date"
                               name="tanggal_kembali"
                               id="tanggal_kembali"
                               class="form-control bg-light @error('tanggal_kembali') is-invalid @enderror"
                               value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+1 day'))) }}"
                               required>
                        @error('tanggal_kembali')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="keterangan" class="form-label small fw-semibold">Keterangan</label>
                    <input type="text"
                           name="keterangan"
                           id="keterangan"
                           class="form-control bg-light @error('keterangan') is-invalid @enderror"
                           value="{{ old('keterangan') }}"
                           placeholder="Catatan tambahan (opsional)">
                    @error('keterangan')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex flex-wrap gap-2 pt-2">
                    <button type="submit"
                            class="btn text-white fw-semibold px-4 py-2.5 rounded-3 shadow-sm"
                            style="background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%); border: none;">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Transaksi
                    </button>
                    <a href="{{ route('rental.index') }}" class="btn btn-light border fw-semibold px-4 py-2.5 rounded-3">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Panel Estimasi Realtime --}}
    <div class="col-lg-4">
        <div class="saas-card p-4 text-white mb-3"
             style="background: linear-gradient(155deg, #0f172a 0%, #1d4ed8 70%, #0284c7 100%);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge rounded-pill px-3 py-1.5" style="background: rgba(255,255,255,0.16); color: #e0f2fe;">
                    Estimasi Biaya
                </span>
                <i class="bi bi-calculator fs-5 text-white-50"></i>
            </div>

            <div class="small text-white-50">Unit Terpilih</div>
            <div class="fw-bold fs-6 mb-2" id="previewUnit">Belum dipilih</div>
            <div class="mb-3">
                <span class="badge rounded-pill font-monospace" id="previewPlat"
                      style="background: rgba(255,255,255,0.16); color: #fff;">-</span>
            </div>

            <div class="border-top border-white border-opacity-15 pt-3 small">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-white-50">Tarif / Hari</span>
                    <span class="fw-semibold" id="previewTarif">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-white-50">Durasi Sewa</span>
                    <span class="fw-semibold" id="previewHari">1 hari</span>
                </div>
                <div class="d-flex justify-content-between align-items-baseline pt-2 border-top border-white border-opacity-15">
                    <span class="text-white-50">Perkiraan Total</span>
                    <span class="fs-4 fw-bold" id="previewTotal" style="font-variant-numeric: tabular-nums;">Rp 0</span>
                </div>
            </div>
        </div>

        <div class="saas-card p-4 small text-secondary">
            <div class="fw-bold text-dark mb-2"><i class="bi bi-info-circle text-primary me-1"></i> Catatan Operasional</div>
            <ul class="mb-0 ps-3">
                <li class="mb-1">Status mobil akan otomatis berubah menjadi <strong>Disewa</strong> setelah transaksi disimpan.</li>
                <li>Perhitungan resmi tetap mengikuti validasi server di <code>RentalController</code>.</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const mobilSelect = document.getElementById('mobil_id');
    const tglSewa = document.getElementById('tanggal_sewa');
    const tglKembali = document.getElementById('tanggal_kembali');

    const previewUnit = document.getElementById('previewUnit');
    const previewPlat = document.getElementById('previewPlat');
    const previewTarif = document.getElementById('previewTarif');
    const previewHari = document.getElementById('previewHari');
    const previewTotal = document.getElementById('previewTotal');

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function updateEstimate() {
        const opt = mobilSelect?.selectedOptions[0];
        const harga = opt ? Number(opt.dataset.harga || 0) : 0;
        const merk = opt && opt.value ? (opt.dataset.merk || 'Unit') : 'Belum dipilih';
        const plat = opt && opt.value ? (opt.dataset.plat || '-') : '-';

        let hari = 1;
        if (tglSewa?.value && tglKembali?.value) {
            const start = new Date(tglSewa.value + 'T00:00:00');
            const end = new Date(tglKembali.value + 'T00:00:00');
            const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));
            hari = diffDays > 0 ? diffDays : 1;
        }

        previewUnit.textContent = merk;
        previewPlat.textContent = plat;
        previewTarif.textContent = formatRupiah(harga);
        previewHari.textContent = hari + ' hari';
        previewTotal.textContent = formatRupiah(harga * hari);
    }

    mobilSelect?.addEventListener('change', updateEstimate);
    tglSewa?.addEventListener('change', updateEstimate);
    tglKembali?.addEventListener('change', updateEstimate);
    updateEstimate();
</script>
@endpush