@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')
@php
    $totalPelanggan = $pelanggan->count();
    $denganCatatan = $pelanggan->filter(fn($p) => filled($p->keterangan))->count();
    $denganKtp = $pelanggan->filter(fn($p) => filled($p->no_ktp))->count();
@endphp

{{-- Header & CTA --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                  style="background: rgba(37, 99, 235, 0.12); color: #1d4ed8;">
                <i class="bi bi-people-fill me-1"></i> Customer CRM
            </span>
        </div>
        <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em;">Data Pelanggan</h4>
        <small class="text-secondary">Kelola identitas penyewa, nomor kontak, verifikasi KTP, dan catatan pelanggan</small>
    </div>

    <a href="{{ route('pelanggan.create') }}"
       class="btn text-white fw-semibold px-4 py-2.5 rounded-3 shadow-sm"
       style="background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%); border: none;">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan
    </a>
</div>

{{-- Ringkasan KPI --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="saas-card p-3.5 h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small fw-semibold">Total Pelanggan</div>
                <div class="fs-4 fw-bold mt-0.5" style="font-variant-numeric: tabular-nums;">{{ $totalPelanggan }}</div>
            </div>
            <div class="rounded-3 d-grid"
                 style="width: 42px; height: 42px; place-items: center; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                <i class="bi bi-person-lines-fill fs-5"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="saas-card p-3.5 h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small fw-semibold">KTP Terdata</div>
                <div class="fs-4 fw-bold mt-0.5 text-success" style="font-variant-numeric: tabular-nums;">{{ $denganKtp }}</div>
            </div>
            <div class="rounded-3 d-grid"
                 style="width: 42px; height: 42px; place-items: center; background: rgba(22, 163, 74, 0.14); color: #15803d;">
                <i class="bi bi-patch-check-fill fs-5"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="saas-card p-3.5 h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small fw-semibold">Dengan Catatan</div>
                <div class="fs-4 fw-bold mt-0.5" style="font-variant-numeric: tabular-nums; color: #0284c7;">{{ $denganCatatan }}</div>
            </div>
            <div class="rounded-3 d-grid"
                 style="width: 42px; height: 42px; place-items: center; background: rgba(14, 165, 233, 0.14); color: #0284c7;">
                <i class="bi bi-sticky-fill fs-5"></i>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Pelanggan --}}
<div class="saas-card overflow-hidden">
    <div class="p-4 bg-white border-bottom border-light-subtle d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="fw-bold">Direktori Penyewa</span>
            <div class="small text-secondary">Cari berdasarkan nama, kode pelanggan, nomor HP, NIK/KTP, atau alamat</div>
        </div>

        <div class="input-group input-group-sm" style="width: 270px;">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-secondary"></i></span>
            <input type="search" id="pelangganSearch" class="form-control bg-light border-start-0" placeholder="Cari nama, KTP, HP...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="pelangganTable">
            <thead class="table-light small text-uppercase text-secondary">
                <tr>
                    <th class="ps-4 py-3" style="width: 64px;">NO</th>
                    <th class="py-3" style="width: 115px;">Kode</th>
                    <th class="py-3" style="min-width: 190px;">Pelanggan</th>
                    <th class="py-3" style="width: 155px;">No. HP</th>
                    <th class="py-3" style="width: 185px;">No. KTP</th>
                    <th class="py-3" style="min-width: 200px;">Alamat</th>
                    <th class="py-3" style="min-width: 140px;">Keterangan</th>
                    <th class="pe-4 py-3 text-end" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggan as $i => $p)
                    <tr>
                        <td class="ps-4 text-secondary fw-semibold">{{ $i + 1 }}</td>
                        <td class="text-nowrap">
                            <span class="badge rounded-pill font-monospace"
                                  style="background: rgba(37, 99, 235, 0.10); color: #1d4ed8;">
                                {{ $p->kode_pelanggan }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                <span class="rounded-circle d-grid fw-bold small flex-shrink-0"
                                      style="width: 34px; height: 34px; place-items: center; background: rgba(15, 23, 42, 0.07); color: #0f172a;">
                                    {{ strtoupper(mb_substr($p->nama, 0, 1)) }}
                                </span>
                                <span class="fw-semibold text-dark text-break">{{ $p->nama }}</span>
                            </div>
                        </td>
                        <td class="small text-nowrap">
                            <i class="bi bi-telephone text-primary me-1"></i>{{ $p->no_hp }}
                        </td>
                        <td class="small text-secondary font-monospace text-nowrap">
                            <i class="bi bi-card-heading me-1"></i>{{ $p->no_ktp }}
                        </td>
                        <td class="text-secondary small text-break" style="max-width: 240px;">
                            {{ $p->alamat }}
                        </td>
                        <td class="text-secondary small text-break" style="max-width: 180px;">
                            {{ $p->keterangan ?? '-' }}
                        </td>
                        <td class="pe-4 text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('pelanggan.edit', $p->id) }}"
                                   class="btn btn-sm btn-outline-warning rounded-3 px-2.5 fw-semibold"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-3 px-2.5 fw-semibold"
                                            onclick="return confirm('Hapus pelanggan ini?')"
                                            title="Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="mx-auto mb-3 rounded-4 d-grid"
                                 style="width: 64px; height: 64px; place-items: center; background: rgba(37, 99, 235, 0.10); color: #2563eb; font-size: 1.75rem;">
                                <i class="bi bi-people"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Belum ada data pelanggan</h6>
                            <p class="text-secondary small mb-3">
                                Tambahkan data penyewa pertama agar bisa langsung diproses di transaksi rental.
                            </p>
                            <a href="{{ route('pelanggan.create') }}"
                               class="btn btn-sm text-white fw-semibold px-4 py-2 rounded-3"
                               style="background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%);">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan Pertama
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const pelangganSearch = document.getElementById('pelangganSearch');
    const pelangganRows = document.querySelectorAll('#pelangganTable tbody tr');

    pelangganSearch?.addEventListener('input', () => {
        const keyword = pelangganSearch.value.toLowerCase().trim();
        pelangganRows.forEach((row) => {
            if (row.querySelector('td[colspan]')) return;
            row.style.display = (!keyword || row.textContent.toLowerCase().includes(keyword)) ? '' : 'none';
        });
    });
</script>
@endpush