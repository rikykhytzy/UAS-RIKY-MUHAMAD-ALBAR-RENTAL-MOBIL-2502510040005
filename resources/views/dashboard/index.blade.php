@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $occupancy    = $totalMobil > 0 ? round(($mobilDisewa / $totalMobil) * 100) : 0;
    $availability = $totalMobil > 0 ? round(($mobilTersedia / $totalMobil) * 100) : 0;
    $avgTicket    = $recentRentals->count() > 0 ? round($recentRentals->avg('total_bayar')) : 0;
    $maxTicket    = $recentRentals->count() > 0 ? (int) $recentRentals->max('total_bayar') : 0;
    $lastTicket   = $recentRentals->count() > 0 ? (int) $recentRentals->first()->total_bayar : 0;
@endphp

@push('styles')
<style>
    .dash-hero {
        background:
            radial-gradient(680px 260px at 88% 15%, rgba(56, 189, 248, 0.34), transparent 60%),
            radial-gradient(520px 260px at 12% 95%, rgba(99, 102, 241, 0.34), transparent 60%),
            linear-gradient(125deg, #090f1d 0%, #1d4ed8 58%, #0284c7 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }
    .kpi-saas {
        border: 1px solid rgba(15, 23, 42, 0.06);
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .kpi-saas:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px -16px rgba(15, 23, 42, 0.22);
    }
    .glass-pill {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(8px);
    }
    .metric-tile {
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 14px;
        padding: 10px 12px;
    }
</style>
@endpush

{{-- Hero Banner --}}
<div class="saas-card dash-hero p-4 p-md-5 mb-4 text-white position-relative overflow-hidden">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="badge rounded-pill glass-pill px-3 py-2 fw-semibold text-white">
                    <i class="bi bi-speedometer2 me-1"></i> Fleet &amp; Revenue Overview
                </span>
                <span class="badge rounded-pill px-3 py-2 fw-medium"
                      style="background: rgba(16, 185, 129, 0.22); color: #a7f3d0;">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem; vertical-align: middle;"></i> Operasional Aktif
                </span>
            </div>
            <h3 class="fw-bold mb-2" style="letter-spacing: -0.025em;">Dashboard Rental Mobil</h3>
            <p class="mb-0 text-white-50" style="max-width: 560px;">
                Pantau utilisasi armada, kesiapan unit, dan arus kas transaksi rental secara real-time dalam satu workspace.
            </p>
        </div>

        <div class="col-lg-5">
            <div class="d-flex flex-wrap justify-content-lg-end gap-2 mb-3">
                <a href="{{ route('rental.create') }}" class="btn btn-light fw-semibold px-3.5 py-2 rounded-3 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Transaksi Rental
                </a>
                <a href="{{ route('mobil.create') }}" class="btn glass-pill text-white fw-semibold px-3.5 py-2 rounded-3">
                    <i class="bi bi-car-front me-1"></i> Tambah Mobil
                </a>
            </div>
            <div class="d-flex flex-wrap justify-content-lg-end gap-3 small text-white-50">
                <span>Rata-rata tiket: <strong class="text-white">Rp {{ number_format($avgTicket, 0, ',', '.') }}</strong></span>
                <span>•</span>
                <span>Petugas: <strong class="text-white">{{ $totalPetugas }}</strong></span>
                <span>•</span>
                <span>Utilisasi: <strong class="text-white">{{ $occupancy }}%</strong></span>
            </div>
        </div>
    </div>
</div>

{{-- Kartu Statistik Utama --}}
<div class="row g-3 g-md-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="saas-card kpi-saas p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-secondary small fw-semibold">Total Mobil</div>
                    <div class="fs-2 fw-bold mt-1" style="font-variant-numeric: tabular-nums;">{{ $totalMobil }}</div>
                </div>
                <div class="rounded-3 d-grid"
                     style="width: 44px; height: 44px; place-items: center; font-size: 1.2rem; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                    <i class="bi bi-car-front-fill"></i>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 small">
                <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                      style="background: rgba(22, 163, 74, 0.14); color: #15803d;">
                    {{ $mobilTersedia }} Tersedia
                </span>
                <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                      style="background: rgba(245, 158, 11, 0.18); color: #b45309;">
                    {{ $mobilDisewa }} Disewa
                </span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="saas-card kpi-saas p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-secondary small fw-semibold">Total Pelanggan</div>
                    <div class="fs-2 fw-bold mt-1" style="font-variant-numeric: tabular-nums;">{{ $totalPelanggan }}</div>
                </div>
                <div class="rounded-3 d-grid"
                     style="width: 44px; height: 44px; place-items: center; font-size: 1.2rem; background: rgba(14, 165, 233, 0.14); color: #0284c7;">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <a href="{{ route('pelanggan.index') }}" class="small fw-semibold text-decoration-none text-primary">
                Kelola pelanggan <i class="bi bi-arrow-right-short"></i>
            </a>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="saas-card kpi-saas p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-secondary small fw-semibold">Rental Aktif</div>
                    <div class="fs-2 fw-bold mt-1" style="font-variant-numeric: tabular-nums;">{{ $rentalAktif }}</div>
                </div>
                <div class="rounded-3 d-grid"
                     style="width: 44px; height: 44px; place-items: center; font-size: 1.2rem; background: rgba(245, 158, 11, 0.18); color: #b45309;">
                    <i class="bi bi-key-fill"></i>
                </div>
            </div>
            <div class="small text-secondary">
                Utilisasi saat ini: <strong class="text-dark">{{ $occupancy }}%</strong>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="saas-card kpi-saas p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-secondary small fw-semibold">Total Pendapatan</div>
                    <div class="fs-4 fw-bold mt-1 text-success" style="font-variant-numeric: tabular-nums;">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </div>
                </div>
                <div class="rounded-3 d-grid"
                     style="width: 44px; height: 44px; place-items: center; font-size: 1.2rem; background: rgba(22, 163, 74, 0.14); color: #15803d;">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
            <a href="{{ route('rental.index') }}" class="small fw-semibold text-decoration-none text-success">
                Lihat riwayat <i class="bi bi-arrow-right-short"></i>
            </a>
        </div>
    </div>
</div>

{{-- Tren Kas & Utilisasi Armada --}}
<div class="row g-3 g-md-4 mb-4">
    <div class="col-lg-8">
        <div class="saas-card kpi-saas p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Tren Kas &amp; Performa Sewa</h6>
                        <small class="text-secondary">Pergerakan nilai kontrak berdasarkan transaksi terakhir</small>
                    </div>
                    <span class="badge rounded-pill px-3 py-2 fw-semibold"
                          style="background: rgba(16, 185, 129, 0.14); color: #047857;">
                        <i class="bi bi-graph-up me-1"></i>Cashflow Trend
                    </span>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <div class="metric-tile">
                            <div class="text-secondary" style="font-size: 0.74rem;">Terakhir</div>
                            <div class="fw-bold text-dark small mt-0.5" style="font-variant-numeric: tabular-nums;">
                                Rp {{ number_format($lastTicket, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="metric-tile">
                            <div class="text-secondary" style="font-size: 0.74rem;">Tertinggi</div>
                            <div class="fw-bold text-primary small mt-0.5" style="font-variant-numeric: tabular-nums;">
                                Rp {{ number_format($maxTicket, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="metric-tile">
                            <div class="text-secondary" style="font-size: 0.74rem;">Rata-rata</div>
                            <div class="fw-bold text-success small mt-0.5" style="font-variant-numeric: tabular-nums;">
                                Rp {{ number_format($avgTicket, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="height: 215px;">
                <canvas id="dashboardCashflowChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="saas-card kpi-saas p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="fw-bold mb-1">Status Armada</h6>
                        <small class="text-secondary">Proporsi unit beroperasi vs siap jalan</small>
                    </div>
                    <div style="width: 66px; height: 66px;">
                        <canvas id="fleetDonutChart"></canvas>
                    </div>
                </div>

                <div class="mt-3 mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Sedang Disewa</span>
                        <span>{{ $mobilDisewa }}/{{ $totalMobil }} ({{ $occupancy }}%)</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 8px;">
                        <div class="progress-bar bg-warning" style="width: {{ $occupancy }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Tersedia</span>
                        <span>{{ $mobilTersedia }}/{{ $totalMobil }} ({{ $availability }}%)</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: {{ $availability }}%"></div>
                    </div>
                </div>
            </div>

            <div class="p-3 rounded-3 bg-light border border-light-subtle d-flex justify-content-between align-items-center small">
                <span class="text-secondary">Tambah penyewa baru</span>
                <a href="{{ route('pelanggan.create') }}" class="fw-semibold text-decoration-none">+ Pelanggan</a>
            </div>
        </div>
    </div>
</div>

{{-- Transaksi Terbaru --}}
<div class="saas-card kpi-saas overflow-hidden">
    <div class="p-4 bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom border-light-subtle">
        <div>
            <span class="fw-bold">Transaksi Rental Terbaru</span>
            <div class="small text-secondary">Aktivitas penyewaan paling akhir</div>
        </div>
        <a href="{{ route('rental.index') }}" class="btn btn-sm btn-outline-secondary rounded-3 px-3 fw-semibold">
            Semua Transaksi
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-secondary">
                <tr>
                    <th class="ps-4 py-3">NO</th>
                    <th class="py-3">Pelanggan</th>
                    <th class="py-3">Mobil</th>
                    <th class="py-3">Petugas</th>
                    <th class="py-3">Periode</th>
                    <th class="py-3">Total Bayar</th>
                    <th class="pe-4 py-3 text-end">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentRentals as $i => $rental)
                    <tr>
                        <td class="ps-4 text-secondary fw-semibold">{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $rental->pelanggan->nama ?? '-' }}</td>
                        <td>{{ trim(($rental->mobil->merk ?? '') . ' ' . ($rental->mobil->model ?? '')) ?: '-' }}</td>
                        <td class="text-secondary small">{{ $rental->petugas->nama ?? '-' }}</td>
                        <td class="small text-nowrap">{{ $rental->tanggal_sewa }} s/d {{ $rental->tanggal_kembali }}</td>
                        <td class="fw-bold text-success text-nowrap" style="font-variant-numeric: tabular-nums;">
                            Rp {{ number_format($rental->total_bayar, 0, ',', '.') }}
                        </td>
                        <td class="pe-4 text-end">
                            <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $rental->status === 'disewa' ? 'bg-warning text-dark' : 'bg-success' }}">
                                {{ ucfirst($rental->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada transaksi rental.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
    const orderedRentals = @json($recentRentals->reverse()->values()->map(fn($r) => [
        'label' => '#' . $r->id . ' ' . ($r->mobil->model ?? 'Unit'),
        'value' => (int) $r->total_bayar,
    ]));

    const chartLabels = orderedRentals.length ? orderedRentals.map((r) => r.label) : ['Awal', 'Belum ada transaksi'];
    const chartValues = orderedRentals.length ? orderedRentals.map((r) => r.value) : [0, 0];
    const hasChartData = chartValues.some((v) => v > 0);

    const canvas = document.getElementById('dashboardCashflowChart');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        const areaGradient = ctx.createLinearGradient(0, 0, 0, 220);
        areaGradient.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
        areaGradient.addColorStop(1, 'rgba(37, 99, 235, 0.01)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Total Bayar',
                    data: chartValues,
                    borderColor: '#2563eb',
                    backgroundColor: areaGradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.38,
                    pointRadius: 4.5,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 2.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (item) => ' Rp ' + Number(item.raw || 0).toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        suggestedMax: hasChartData ? undefined : 1000000,
                        grid: { color: 'rgba(15, 23, 42, 0.06)' },
                        ticks: {
                            precision: 0,
                            callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID')
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const donutCanvas = document.getElementById('fleetDonutChart');
    if (donutCanvas) {
        const disewa = {{ (int) $mobilDisewa }};
        const tersedia = {{ (int) $mobilTersedia }};
        const total = disewa + tersedia;

        new Chart(donutCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Disewa', 'Tersedia'],
                datasets: [{
                    data: total > 0 ? [disewa, tersedia] : [0, 1],
                    backgroundColor: total > 0 ? ['#f59e0b', '#16a34a'] : ['#e2e8f0'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: { legend: { display: false }, tooltip: { enabled: total > 0 } }
            }
        });
    }
</script>
@endpush