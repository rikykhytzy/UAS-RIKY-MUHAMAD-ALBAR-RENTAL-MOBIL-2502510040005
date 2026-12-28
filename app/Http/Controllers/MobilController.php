<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MobilController extends Controller
{
    public function index()
    {
        $mobil = Mobil::latest()->get();
        return view('mobil.index', compact('mobil'));
    }

    public function create()
    {
        $nextKode = $this->generateNextKodeMobil();

        return view('mobil.create', compact('nextKode'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'kode_mobil' => strtoupper(trim((string) $request->input('kode_mobil'))),
            'no_polisi'  => strtoupper(trim((string) $request->input('no_polisi'))),
        ]);

        $validated = $request->validate([
            'kode_mobil'        => 'nullable|string|max:20|unique:mobil,kode_mobil',
            'merk'              => 'required|string|max:100',
            'model'             => 'required|string|max:100',
            'tahun'             => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'no_polisi'         => 'required|string|max:15|unique:mobil,no_polisi',
            'harga_sewa_harian' => 'required|integer|min:1',
            'status'            => 'required|in:tersedia,disewa',
            'keterangan'        => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use (&$validated) {
            $kode = $validated['kode_mobil'] ?? '';

            if ($kode === '' || Mobil::where('kode_mobil', $kode)->lockForUpdate()->exists()) {
                $kode = $this->generateNextKodeMobil();
            }

            $validated['kode_mobil'] = $kode;
            Mobil::create($validated);
        });

        return redirect()->route('mobil.index')->with('success', 'Data mobil berhasil ditambahkan.');
    }

    public function edit(Mobil $mobil)
    {
        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request, Mobil $mobil)
    {
        $request->merge([
            'kode_mobil' => strtoupper(trim((string) $request->input('kode_mobil'))),
            'no_polisi'  => strtoupper(trim((string) $request->input('no_polisi'))),
        ]);

        $validated = $request->validate([
            'kode_mobil'        => 'required|string|max:20|unique:mobil,kode_mobil,' . $mobil->id,
            'merk'              => 'required|string|max:100',
            'model'             => 'required|string|max:100',
            'tahun'             => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'no_polisi'         => 'required|string|max:15|unique:mobil,no_polisi,' . $mobil->id,
            'harga_sewa_harian' => 'required|integer|min:1',
            'status'            => 'required|in:tersedia,disewa',
            'keterangan'        => 'nullable|string|max:255',
        ]);

        $mobil->update($validated);

        return redirect()->route('mobil.index')->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy(Mobil $mobil)
    {
        $mobil->delete();

        return redirect()->route('mobil.index')->with('success', 'Data mobil berhasil dihapus.');
    }

    private function generateNextKodeMobil(): string
    {
        $prefix = 'MBL';
        $lastKode = Mobil::where('kode_mobil', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('kode_mobil');

        $nextNumber = 1;
        if ($lastKode && preg_match('/(\d+)$/', $lastKode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        do {
            $candidate = $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Mobil::where('kode_mobil', $candidate)->exists());

        return $candidate;
    }
}