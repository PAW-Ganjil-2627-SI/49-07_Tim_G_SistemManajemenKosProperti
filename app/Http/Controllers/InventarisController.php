<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Kamar;

class InventarisController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventaris::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('barang', 'like', "%{$cari}%")
                  ->orWhere('merek', 'like', "%{$cari}%")
                  ->orWhere('lokasi', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('lokasi') && $request->lokasi !== 'Semua lokasi') {
            $query->where('lokasi', $request->lokasi);
        }

        if ($request->filled('kondisi') && $request->kondisi !== 'Semua kondisi') {
            $query->where('kondisi', $request->kondisi);
        }

        $inventaris = $query->orderBy('id')->get();

        return view('inventaris.index', compact('inventaris'));
    }

    public function create()
    {
        $daftarMerek = Inventaris::query()->distinct()->orderBy('merek')->pluck('merek');

        return view('inventaris.create', [
            'inventaris' => new Inventaris(),
            'daftarMerek' => $daftarMerek,
        ]);

        $daftarKamar = Kamar::orderBy ('kode_kamar')->get();
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        Inventaris::create($data);

        return redirect()->route('inventaris.index')->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    public function show(Inventaris $inventaris)
    {
        return view('inventaris.show', compact('inventaris'));
    }

    public function edit(Inventaris $inventaris)
    {
        $daftarMerek = Inventaris::query()->distinct()->orderBy('merek')->pluck('merek');

        return view('inventaris.edit', compact('inventaris', 'daftarMerek'));
        return view('inventaris.create', [
            'inventaris' => new Inventaris(),
            'daftarMerek' => $daftarMerek,
            'daftarKamar' => $daftarKamar
        ]);
    }

    public function update(Request $request, Inventaris $inventaris)
    {
        $data = $this->validatedData($request);
        $inventaris->update($data);

        return redirect()->route('inventaris.index')->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy(Inventaris $inventaris)
    {
        $inventaris->delete();

        return redirect()->route('inventaris.index')->with('success', 'Data inventaris berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'lokasi' => ['required', 'string', 'max:50', Rule::in(array_merge(...array_values(Inventaris::DAFTAR_LOKASI)))],
            'barang' => ['required', 'string', 'max:50', Rule::in(Inventaris::DAFTAR_BARANG)],
            'merek' => ['required', 'string', 'max:50'],
            'kondisi' => ['required', Rule::in(Inventaris::KONDISI)],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'kamar_id' => ['nullable', 'exists;kamar, id_kamar'],
        ]);
    }
}
