<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['pelanggan', 'mobil', 'petugas'])->latest()->get();
        return view('rental.index', compact('rentals'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $mobil = Mobil::where('status', 'tersedia')->get();
        $petugas = User::all();
        return view('rental.create', compact('pelanggan', 'mobil', 'petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'user_id' => 'required|exists:users,id',
            'mobil_id' => 'required|exists:mobil,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
        ]);

        $mobil = Mobil::findOrFail($request->mobil_id);
        $tglSewa = Carbon::parse($request->tanggal_sewa);
        $tglKembali = Carbon::parse($request->tanggal_kembali);

        $totalHari = max(1, $tglSewa->diffInDays($tglKembali));
        $totalBayar = $totalHari * $mobil->harga_sewa_harian;

        Rental::create([
            'pelanggan_id' => $request->pelanggan_id,
            'user_id' => $request->user_id,
            'mobil_id' => $request->mobil_id,
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'total_hari' => $totalHari,
            'total_bayar' => $totalBayar,
            'status' => 'disewa',
            'keterangan' => $request->keterangan,
        ]);

        $mobil->update(['status' => 'disewa']);

        return redirect()->route('rental.index')->with('success', 'Transaksi rental berhasil ditambahkan!');
    }

    public function selesai($id)
    {
        $rental = Rental::findOrFail($id);
        $rental->update(['status' => 'selesai']);
        $rental->mobil->update(['status' => 'tersedia']);

        return redirect()->route('rental.index')->with('success', 'Rental selesai, mobil kembali tersedia.');
    }
}