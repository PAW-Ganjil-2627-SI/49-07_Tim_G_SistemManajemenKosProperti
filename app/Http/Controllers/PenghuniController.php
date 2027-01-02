<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenghuniController extends Controller
{
    private function rules(?int $id = null): array
    {
        return [
            'nama'           => 'required|string|max:255',
            'no_ktp'         => ['required', 'digits:16', Rule::unique('penghuni', 'no_ktp')->ignore($id)],
            'pekerjaan'      => 'required|in:Mahasiswa,Karyawan,Lainnya',
            'no_hp'          => 'required|string|max:20',
            'kontak_darurat' => 'required|string|max:255',
            'no_kamar'       => 'required|string|max:20',
        ];
    }

    public function index()
    {
        $kamars = Kamar::orderBy('kode_kamar')->get();
        $query = Penghuni::with('kamar')->orderBy('id');
        if ($request->filled('kamar_id')) {
            $query->where('kamar_id', $request->kamar_id);
        }
        $penghuni = $query->get();
        return view('penghuni.index', compact('penghuni', 'kamars'));
    }

    public function create()
    {
        $kamars = Kamar::orderBy('kode_kamar')->get();
        return view('penghuni.create', [
            'penghuni' => new Penghuni,
            'kamars' => $kamars,
        ]);
    }

    public function store(Request $request)
    {
        Penghuni::create($request->validate($this->rules()));

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil ditambahkan.');
    }

    public function show(Penghuni $penghuni)
    {
        return view('penghuni.show', compact('penghuni'));
    }

    public function edit(Penghuni $penghuni)
    {
        $kamars = Kamar::orderBy('kode_kamar')->get();
        return view('penghuni.edit',
        compact('penghuni', 'kamars'));
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $penghuni->update($request->validate($this->rules($penghuni->id)));

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(Penghuni $penghuni)
    {
        $penghuni->delete();

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil dihapus.');
    }
}