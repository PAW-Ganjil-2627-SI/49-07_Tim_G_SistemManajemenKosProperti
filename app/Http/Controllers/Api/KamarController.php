<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KamarResource;
use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return KamarResource::collection(
            Kamar::all()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_kamar' => 'required|string',
            'tipe' => 'required|string',
            'panjang' => 'required|numeric',
            'lebar' => 'required|numeric',
            'harga_sewa' => 'required|numeric',
            'status' => 'required|string',
            'fasilitas' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        return new KamarResource(
            Kamar::create($data)
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Kamar $kamar)
    {
        return new KamarResource($kamar);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kamar $kamar)
    {
        $data = $request->validate([
            'kode_kamar' => 'required|string',
            'tipe' => 'required|string',
            'panjang' => 'required|numeric',
            'lebar' => 'required|numeric',
            'harga_sewa' => 'required|numeric',
            'status' => 'required|string',
            'fasilitas' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $kamar->update($data);

        return new KamarResource($kamar);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kamar $kamar)
    {
        $kamar->delete();

        return response()->noContent();
    }
}
