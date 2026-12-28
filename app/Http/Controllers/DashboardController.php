<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Rental;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMobil = Mobil::count();
        $mobilTersedia = Mobil::where('status', 'tersedia')->count();
        $mobilDisewa = Mobil::where('status', 'disewa')->count();
        $totalPelanggan = Pelanggan::count();
        $totalPetugas = User::count();
        $rentalAktif = Rental::where('status', 'disewa')->count();
        $totalPendapatan = Rental::sum('total_bayar');

        $recentRentals = Rental::with(['pelanggan', 'mobil', 'petugas'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalMobil',
            'mobilTersedia',
            'mobilDisewa',
            'totalPelanggan',
            'totalPetugas',
            'rentalAktif',
            'totalPendapatan',
            'recentRentals'
        ));
    }
}