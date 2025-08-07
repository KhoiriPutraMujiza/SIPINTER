<?php

namespace App\Http\Controllers;

use App\Models\LokasiKantor;
use App\Models\Provinsi;
use App\Models\KabKota;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LokasiKantorController extends Controller
{
    public function index(Request $request)
    {
        $provinsis = Provinsi::all();
        $kabKotas = KabKota::all();

        $query = LokasiKantor::with(['kabKota']);

        if ($request->filled('kab_kota_id')) {
            $query->where('kab_kota_id', $request->kab_kota_id);
        }

        $lokasiKantors = $query->latest()->get();

        return view('pages.lokasi-kantor.index', compact('lokasiKantors', 'provinsis', 'kabKotas'));
    }

    public function create()
    {
        $provinsis = Provinsi::all();
        $kabKotas = KabKota::all();

        return view('pages.lokasi-kantor.create', compact('provinsis', 'kabKotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kantor' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'telepon' => ['nullable', 'string', 'max:255'],
            'kab_kota_id' => ['required', 'exists:kab_kotas,id'],
        ]);

        LokasiKantor::create([
            'nama_kantor' => $request->nama_kantor,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'kab_kota_id' => $request->kab_kota_id,
        ]);

        return redirect()->route('lokasi-kantor.index')->with('success', 'Lokasi kantor berhasil ditambahkan.');
    }

    public function edit(LokasiKantor $lokasiKantor)
    {
        $provinsis = Provinsi::all();
        $kabKotas = KabKota::all();

        return view('pages.lokasi-kantor.edit', compact('lokasiKantor', 'provinsis', 'kabKotas'));
    }

    public function update(Request $request, LokasiKantor $lokasiKantor)
    {
        $request->validate([
            'nama_kantor' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'telepon' => ['nullable', 'string', 'max:255'],
            'kab_kota_id' => ['required', 'exists:kab_kotas,id'],
        ]);

        $lokasiKantor->update([
            'nama_kantor' => $request->nama_kantor,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'kab_kota_id' => $request->kab_kota_id,
        ]);

        return redirect()->route('lokasi-kantor.index')->with('success', 'Lokasi kantor berhasil diperbarui.');
    }

    public function destroy(LokasiKantor $lokasiKantor)
    {
        $lokasiKantor->delete();

        return redirect()->route('lokasi-kantor.index')->with('success', 'Lokasi kantor berhasil dihapus.');
    }
}
