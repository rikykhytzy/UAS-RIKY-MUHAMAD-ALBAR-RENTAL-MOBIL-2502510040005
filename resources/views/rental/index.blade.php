@extends('layouts.app')

@section('title', 'Data Rental')

@section('content')
@php
    $totalTransaksi = $rentals->count();
    $aktifCount = $rentals->where('status', 'disewa')->count();
    $selesaiCount = $rentals->where('status', '!=', 'disewa')->count();
    $omzetTampil = $rentals->sum('total_bayar');
@endphp

{{-- Header & CTA --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                  style="background: rgba(37, 99, 235, 0.12); color: #1d4ed8;">
                <i class="bi bi-receipt-cutoff me-1"></i> Booking &amp; Dispatch
            </span>
        </div>
        <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em;">Daftar Transaksi Rental</h4>
        <small class="text-secondary">Kelola kontrak sewa, durasi hari, pembayaran, dan status pengembalian unit</small>
    </div>

    <a href="{{ route('rental.create') }}"
       class="btn text-white fw-semibold px-4 py-2.5 rounded-3 shadow-sm"
       style="background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%); border: none;">
        <i class="bi bi-plus-lg me-1"></i> Tambah Rental
    </a>
</div>

{{-- Ringkasan KPI --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="saas-card p-3.5 h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small fw-semibold">Total Transaksi</div>
                <div class="fs-4 fw-bold mt-0.5" style="font-variant-numeric: tabular-nums;">{{ $totalTransaksi }}</div>
            </div>
            <div class="rounded-3 d-grid"
                 style="width: 42px; height: 42px; place-items: center; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                <i class="bi bi-journal-text fs-5"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="saas-card p-3.5 h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small fw-semibold">Sedang Disewa</div>
                <div class="fs-4 fw-bold mt-0.5" style="font-variant-numeric: tabular-nums; color: #b45309;">{{ $aktifCount }}</div>
            </div>
            <div class="rounded-3 d-grid"
                 style="width: 42px; height: 42px; place-items: center; background: rgba(245, 158, 11, 0.18); color: #b45309;">
                <i class="bi bi-key-fill fs-5"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="saas-card p-3.5 h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small fw-semibold">Selesai</div>
                <div class="fs-4 fw-bold mt-0.5" style="font-variant-numeric: tabular-nums; color: #15803d;">{{ $selesaiCount }}</div>
            </div>
            <div class="rounded-3 d-grid"
                 style="width: 42px; height: 42px; place-items: center; background: rgba(22, 163, 74, 0.14); color: #15803d;">
                <i class="bi bi-check2-circle fs-5"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="saas-card p-3.5 h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small fw-semibold">Nilai Transaksi</div>
                <div class="fs-5 fw-bold mt-0.5 text-success" style="font-variant-numeric: tabular-nums;">
                    Rp {{ number_format($omzetTampil, 0, ',', '.') }}
                </div>
            </div>
            <div class="rounded-3 d-grid"
                 style="width: 42px; height: 42px; place-items: center; background: rgba(14, 165, 233, 0.14); color: #0284c7;">
                <i class="bi bi-cash-stack fs-5"></i>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Transaksi --}}
<div class="saas-card overflow-hidden">
    <div class="p-4 bg-white border-bottom border-light-subtle d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="fw-bold">Riwayat &amp; Kontrak Aktif</span>
            <div class="small text-secondary">Klik <strong>Selesai</strong> untuk mengembalikan unit ke status tersedia</div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="btn-group btn-group-sm" role="group" aria-label="Filter status">
                <button type="button" class="btn btn-dark rounded-start-3 px-3 filter-status active" data-status="all">Semua</button>
                <button type="button" class="btn btn-outline-secondary px-3 filter-status" data-status="disewa">Disewa</button>
                <button type="button" class="btn btn-outline-secondary rounded-end-3 px-3 filter-status" data-status="selesai">Selesai</button>
            </div>

            <div class="input-group input-group-sm" style="width: 240px;">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-secondary"></i></span>
                <input type="search" id="rentalSearch" class="form-control bg-light border-start-0" placeholder="Cari pelanggan, plat...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="rentalTable">
            <thead class="table-light small text-uppercase text-secondary">
                <tr>
                    <th class="ps-4 py-3">NO</th>
                    <th class="py-3">Pelanggan</th>
                    <th class="py-3">Armada</th>
                    <th class="py-3">Petugas</th>
                    <th class="py-3">Periode Sewa</th>
                    <th class="py-3">Durasi</th>
                    <th class="py-3">Total Bayar</th>
                    <th class="py-3">Status</th>
                    <th class="pe-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rentals as $i => $rental)
                    <tr data-status="{{ $rental->status }}">
                        <td class="ps-4 text-secondary fw-semibold">{{ $i + 1 }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $rental->pelanggan->nama ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">
                                {{ trim(($rental->mobil->merk ?? '') . ' ' . ($rental->mobil->model ?? '')) ?: '-' }}
                            </div>
                            <span class="badge rounded-pill font-monospace mt-1"
                                  style="background: rgba(15, 23, 42, 0.07); color: #0f172a; font-size: 0.72rem;">
                                {{ $rental->mobil->no_polisi ?? '-' }}
                            </span>
                        </td>
                        <td class="text-secondary small">{{ $rental->petugas->nama ?? '-' }}</td>
                        <td class="small">
                            <div><i class="bi bi-calendar-check text-primary me-1"></i>{{ $rental->tanggal_sewa }}</div>
                            <div class="text-secondary"><i class="bi bi-calendar-x me-1"></i>{{ $rental->tanggal_kembali }}</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-2.5 py-1.5"
                                  style="background: rgba(37, 99, 235, 0.10); color: #1d4ed8;">
                                {{ $rental->total_hari }} hari
                            </span>
                        </td>
                        <td class="fw-bold text-success" style="font-variant-numeric: tabular-nums;">
                            Rp {{ number_format($rental->total_bayar, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($rental->status === 'disewa')
                                <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                      style="background: rgba(245, 158, 11, 0.18); color: #b45309;">
                                    <i class="bi bi-clock-history me-1"></i>Disewa
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                      style="background: rgba(22, 163, 74, 0.14); color: #15803d;">
                                    <i class="bi bi-check-circle-fill me-1"></i>{{ ucfirst($rental->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            @if ($rental->status === 'disewa')
                                <form action="{{ route('rental.selesai', $rental->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="btn btn-sm btn-success rounded-3 px-3 fw-semibold"
                                            onclick="return confirm('Selesaikan rental ini?')">
                                        <i class="bi bi-check2 me-1"></i>Selesai
                                    </button>
                                </form>
                            @else
                                <span class="text-secondary small fw-medium">
                                    <i class="bi bi-lock-fill me-1"></i>Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="mx-auto mb-3 rounded-4 d-grid"
                                 style="width: 64px; height: 64px; place-items: center; background: rgba(37, 99, 235, 0.10); color: #2563eb; font-size: 1.75rem;">
                                <i class="bi bi-car-front"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Belum ada transaksi rental</h6>
                            <p class="text-secondary small mb-3">
                                Mulai catat penyewaan pertama untuk melacak armada, durasi hari, dan pendapatan.
                            </p>
                            <a href="{{ route('rental.create') }}"
                               class="btn btn-sm text-white fw-semibold px-4 py-2 rounded-3"
                               style="background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%);">
                                <i class="bi bi-plus-lg me-1"></i> Buat Transaksi Pertama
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
    const searchInput = document.getElementById('rentalSearch');
    const filterButtons = document.querySelectorAll('.filter-status');
    const rows = document.querySelectorAll('#rentalTable tbody tr[data-status]');
    let activeStatus = 'all';

    function applyRentalFilters() {
        const keyword = (searchInput?.value || '').toLowerCase().trim();
        rows.forEach((row) => {
            const status = row.dataset.status;
            const text = row.textContent.toLowerCase();
            const matchStatus = activeStatus === 'all' || status === activeStatus;
            const matchSearch = !keyword || text.includes(keyword);
            row.style.display = (matchStatus && matchSearch) ? '' : 'none';
        });
    }

    searchInput?.addEventListener('input', applyRentalFilters);

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeStatus = btn.dataset.status;
            filterButtons.forEach((b) => {
                b.classList.remove('btn-dark', 'active');
                b.classList.add('btn-outline-secondary');
            });
            btn.classList.remove('btn-outline-secondary');
            btn.classList.add('btn-dark', 'active');
            applyRentalFilters();
        });
    });
</script>
@endpush