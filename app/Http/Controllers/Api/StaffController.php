<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StaffResource;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        return StaffResource::collection(Staff::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        return new StaffResource(Staff::create($data));
    }

    public function show(Staff $staff)
    {
        return new StaffResource($staff);
    }

    public function update(Request $request, Staff $staff)
    {
        $staff->update($request->validate($this->aturan()));

        return new StaffResource($staff);
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();

        return response()->noContent();
    }

    // Sama dengan aturan di StaffController (web)
    private function aturan(): array
    {
        return [
            'nama'       => 'required|string|max:100',
            'jobdesk'    => 'required|in:Pemilik Kos,Cleaning Service,Security Guard',
            'no_telepon' => 'required|string|max:20',
            'usia'       => 'required|integer|min:17|max:80',
            'ttl'        => 'required|string|max:100',
            'area_kerja' => 'required|string|max:50',
        ];
    }
}
