<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InventarisResource;
use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index()
    {
        return InventarisResource::collection(Inventaris::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        return new InventarisResource(Inventaris::create($data));
    }

    public function show(Inventaris $inventaris)
    {
        return new InventarisResource($inventaris);
    }

    public function update(Request $request, Inventaris $inventaris)
    {
        $inventaris->update($request->validate($this->aturan()));
        return new InventarisResource($inventaris);
    }

    public function destroy(Inventaris $inventaris)
    {
        $inventaris->delete();
        return response()->noContent();
    }

    private function aturan(): array
    {
        return [
            'lokasi'     => 'required|max:50',
            'barang'     => 'required|max:50',
            'merek'      => 'required|max:50',
            'kondisi'    => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'keterangan' => 'nullable|max:255',
        ];
    }
}
