@extends('layouts.app')

@section('title', 'Data Mobil')

@section('content')
@php
    $totalUnit = $mobil->count();
    $tersediaCount = $mobil->where('status', 'tersedia')->count();
    $disewaCount = $mobil->where('status', '!=', 'tersedia')->count();
    $rataTarif = $totalUnit > 0 ? round($mobil->avg('harga_sewa_harian')) : 0;
@endphp

{{-- Header & CTA --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                  style="background: rgba(37, 99, 235, 0.12); color: #1d4ed8;">
                <i class="bi bi-car-front-fill me-1"></i> Fleet Inventory
            </span>
        </div>
        <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em;">Data Mobil</h4>
        <small class="text-secondary">Kelola katalog unit, plat nomor, tarif sewa harian, dan ketersediaan armada</small>
    </div>

    <a href="{{ route('mobil.create') }}"
       class="btn text-white fw-semibold px-4 py-2.5 rounded-3 shadow-sm"
       style="background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%); border: none;">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mobil
    </a>
</div>

{{-- Ringkasan KPI --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="saas-card p-3.5 h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small fw-semibold">Total Unit</div>
                <div class="fs-4 fw-bold mt-0.5" style="font-variant-numeric: tabular-nums;">{{ $totalUnit }}</div>
            </div>
            <div class="rounded-3 d-grid"
                 style="width: 42px; height: 42px; place-items: center; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                <i class="bi bi-car-front fs-5"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="saas-card p-3.5 h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small fw-semibold">Tersedia</div>
                <div class="fs-4 fw-bold mt-0.5" style="font-variant-numeric: tabular-nums; color: #15803d;">{{ $tersediaCount }}</div>
            </div>
            <div class="rounded-3 d-grid"
                 style="width: 42px; height: 42px; place-items: center; background: rgba(22, 163, 74, 0.14); color: #15803d;">
                <i class="bi bi-check-circle-fill fs-5"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="saas-card p-3.5 h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small fw-semibold">Sedang Disewa</div>
                <div class="fs-4 fw-bold mt-0.5" style="font-variant-numeric: tabular-nums; color: #b45309;">{{ $disewaCount }}</div>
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
                <div class="text-secondary small fw-semibold">Rata-rata Tarif / Hari</div>
                <div class="fs-5 fw-bold mt-0.5 text-primary" style="font-variant-numeric: tabular-nums;">
                    Rp {{ number_format($rataTarif, 0, ',', '.') }}
                </div>
            </div>
            <div class="rounded-3 d-grid"
                 style="width: 42px; height: 42px; place-items: center; background: rgba(14, 165, 233, 0.14); color: #0284c7;">
                <i class="bi bi-tags-fill fs-5"></i>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Armada --}}
<div class="saas-card overflow-hidden">
    <div class="p-4 bg-white border-bottom border-light-subtle d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="fw-bold">Daftar Armada Terdaftar</span>
            <div class="small text-secondary">Filter berdasarkan status ketersediaan atau cari kode, merk, dan plat nomor</div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="btn-group btn-group-sm" role="group" aria-label="Filter status mobil">
                <button type="button" class="btn btn-dark rounded-start-3 px-3 filter-mobil active" data-status="all">Semua</button>
                <button type="button" class="btn btn-outline-secondary px-3 filter-mobil" data-status="tersedia">Tersedia</button>
                <button type="button" class="btn btn-outline-secondary rounded-end-3 px-3 filter-mobil" data-status="disewa">Disewa</button>
            </div>

            <div class="input-group input-group-sm" style="width: 240px;">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-secondary"></i></span>
                <input type="search" id="mobilSearch" class="form-control bg-light border-start-0" placeholder="Cari merk, kode, plat...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="mobilTable">
            <thead class="table-light small text-uppercase text-secondary">
                <tr>
                    <th class="ps-4 py-3">NO</th>
                    <th class="py-3">Kode</th>
                    <th class="py-3">Merk &amp; Model</th>
                    <th class="py-3">Tahun</th>
                    <th class="py-3">No. Polisi</th>
                    <th class="py-3">Harga / Hari</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Keterangan</th>
                    <th class="pe-4 py-3 text-end" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mobil as $i => $m)
                    <tr data-status="{{ $m->status }}">
                        <td class="ps-4 text-secondary fw-semibold">{{ $i + 1 }}</td>
                        <td>
                            <span class="badge rounded-pill font-monospace"
                                  style="background: rgba(37, 99, 235, 0.10); color: #1d4ed8;">
                                {{ $m->kode_mobil }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $m->merk }} {{ $m->model }}</div>
                        </td>
                        <td class="text-secondary">{{ $m->tahun }}</td>
                        <td>
                            <span class="badge rounded-pill font-monospace"
                                  style="background: rgba(15, 23, 42, 0.07); color: #0f172a;">
                                {{ $m->no_polisi }}
                            </span>
                        </td>
                        <td class="fw-bold text-success" style="font-variant-numeric: tabular-nums;">
                            Rp {{ number_format($m->harga_sewa_harian, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($m->status === 'tersedia')
                                <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                      style="background: rgba(22, 163, 74, 0.14); color: #15803d;">
                                    <i class="bi bi-check-circle-fill me-1"></i>Tersedia
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                      style="background: rgba(245, 158, 11, 0.18); color: #b45309;">
                                    <i class="bi bi-clock-history me-1"></i>{{ ucfirst($m->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="text-secondary small">{{ $m->keterangan ?? '-' }}</td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('mobil.edit', $m->id) }}"
                                   class="btn btn-sm btn-outline-warning rounded-3 px-2.5 fw-semibold"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('mobil.destroy', $m->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-3 px-2.5 fw-semibold"
                                            onclick="return confirm('Hapus mobil ini?')"
                                            title="Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="mx-auto mb-3 rounded-4 d-grid"
                                 style="width: 64px; height: 64px; place-items: center; background: rgba(37, 99, 235, 0.10); color: #2563eb; font-size: 1.75rem;">
                                <i class="bi bi-car-front"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Belum ada data mobil</h6>
                            <p class="text-secondary small mb-3">
                                Tambahkan unit armada pertama agar bisa dipilih saat membuat transaksi rental.
                            </p>
                            <a href="{{ route('mobil.create') }}"
                               class="btn btn-sm text-white fw-semibold px-4 py-2 rounded-3"
                               style="background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%);">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Mobil Pertama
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
    const mobilSearch = document.getElementById('mobilSearch');
    const mobilFilters = document.querySelectorAll('.filter-mobil');
    const mobilRows = document.querySelectorAll('#mobilTable tbody tr[data-status]');
    let mobilStatus = 'all';

    function applyMobilFilters() {
        const keyword = (mobilSearch?.value || '').toLowerCase().trim();
        mobilRows.forEach((row) => {
            const status = row.dataset.status;
            const text = row.textContent.toLowerCase();
            const matchStatus = mobilStatus === 'all' || status === mobilStatus;
            const matchSearch = !keyword || text.includes(keyword);
            row.style.display = (matchStatus && matchSearch) ? '' : 'none';
        });
    }

    mobilSearch?.addEventListener('input', applyMobilFilters);

    mobilFilters.forEach((btn) => {
        btn.addEventListener('click', () => {
            mobilStatus = btn.dataset.status;
            mobilFilters.forEach((b) => {
                b.classList.remove('btn-dark', 'active');
                b.classList.add('btn-outline-secondary');
            });
            btn.classList.remove('btn-outline-secondary');
            btn.classList.add('btn-dark', 'active');
            applyMobilFilters();
        });
    });
</script>
@endpush