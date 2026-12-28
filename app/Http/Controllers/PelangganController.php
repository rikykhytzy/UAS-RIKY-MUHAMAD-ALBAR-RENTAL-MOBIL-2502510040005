<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::latest()->get();
        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        $nextKode = $this->generateNextKodePelanggan();

        return view('pelanggan.create', compact('nextKode'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'kode_pelanggan' => strtoupper(trim((string) $request->input('kode_pelanggan'))),
            'no_hp'          => trim((string) $request->input('no_hp')),
            'no_ktp'         => trim((string) $request->input('no_ktp')),
        ]);

        $validated = $request->validate([
            'kode_pelanggan' => 'nullable|string|max:20|unique:pelanggan,kode_pelanggan',
            'nama'           => 'required|string|max:100',
            'no_hp'          => 'required|string|max:15',
            'alamat'         => 'required|string',
            'no_ktp'         => 'required|string|max:20|unique:pelanggan,no_ktp',
            'keterangan'     => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use (&$validated) {
            $kode = $validated['kode_pelanggan'] ?? '';

            if ($kode === '' || Pelanggan::where('kode_pelanggan', $kode)->lockForUpdate()->exists()) {
                $kode = $this->generateNextKodePelanggan();
            }

            $validated['kode_pelanggan'] = $kode;
            Pelanggan::create($validated);
        });

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->merge([
            'kode_pelanggan' => strtoupper(trim((string) $request->input('kode_pelanggan'))),
            'no_hp'          => trim((string) $request->input('no_hp')),
            'no_ktp'         => trim((string) $request->input('no_ktp')),
        ]);

        $validated = $request->validate([
            'kode_pelanggan' => 'required|string|max:20|unique:pelanggan,kode_pelanggan,' . $pelanggan->id,
            'nama'           => 'required|string|max:100',
            'no_hp'          => 'required|string|max:15',
            'alamat'         => 'required|string',
            'no_ktp'         => 'required|string|max:20|unique:pelanggan,no_ktp,' . $pelanggan->id,
            'keterangan'     => 'nullable|string|max:255',
        ]);

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }

    private function generateNextKodePelanggan(): string
    {
        $prefix = 'PLG';
        $lastKode = Pelanggan::where('kode_pelanggan', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('kode_pelanggan');

        $nextNumber = 1;
        if ($lastKode && preg_match('/(\d+)$/', $lastKode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        do {
            $candidate = $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Pelanggan::where('kode_pelanggan', $candidate)->exists());

        return $candidate;
    }
}