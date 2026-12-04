<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PenghuniResource;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenghuniController extends Controller
{
    public function index()
    {
        return PenghuniResource::collection(Penghuni::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        return new PenghuniResource(Penghuni::create($data));
    }

    public function show(Penghuni $penghuni)
    {
        return new PenghuniResource($penghuni);
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $penghuni->update($request->validate($this->aturan($penghuni->id)));

        return new PenghuniResource($penghuni);
    }

    public function destroy(Penghuni $penghuni)
    {
        $penghuni->delete();

        return response()->noContent();
    }

    // Sama dengan aturan di PenghuniController (web)
    private function aturan(?int $id = null): array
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
}
