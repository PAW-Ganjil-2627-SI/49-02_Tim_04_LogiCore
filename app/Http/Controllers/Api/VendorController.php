<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Daftar vendor',
            'data'    => Vendor::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_perusahaan' => 'required',
            'kategori'        => 'required',
            'email'           => 'required|email',
            'telepon'         => 'required',
            'alamat'          => 'required',
            'kota'            => 'required',
            'npwp'            => 'nullable',
            'nib'             => 'nullable',
            'nama_pic'        => 'required',
            'telepon_pic'     => 'required',
            'status'          => 'required|in:0,1',
        ]);

        return response()->json([
            'message' => 'Vendor berhasil ditambahkan',
            'data'    => Vendor::create($data),
        ], 201);
    }

    public function show(Vendor $vendor)
    {
        return response()->json([
            'message' => 'Detail vendor',
            'data'    => $vendor,
        ]);
    }

    public function update(Request $request, Vendor $vendor)
    {
        $data = $request->validate([
            'nama_perusahaan' => 'sometimes|required',
            'kategori'        => 'sometimes|required',
            'email'           => 'sometimes|required|email',
            'telepon'         => 'sometimes|required',
            'alamat'          => 'sometimes|required',
            'kota'            => 'sometimes|required',
            'npwp'            => 'nullable',
            'nib'             => 'nullable',
            'nama_pic'        => 'sometimes|required',
            'telepon_pic'     => 'sometimes|required',
            'status'          => 'sometimes|required|in:0,1',
        ]);

        $vendor->update($data);

        return response()->json([
            'message' => 'Vendor berhasil diubah',
            'data'    => $vendor,
        ]);
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->delete();

        return response()->json([
            'message' => 'Vendor berhasil dihapus',
        ]);
    }
}