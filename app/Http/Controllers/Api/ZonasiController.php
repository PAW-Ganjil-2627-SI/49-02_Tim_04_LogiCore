<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Zonasi;
use Illuminate\Http\Request;

class ZonasiController extends Controller
{
    private function rules(): array
    {
        return [
            'zona'         => 'required|string|max:100',
            'nomor_lorong' => 'required|string|max:50',
            'kode_rak'     => 'required|string|max:50',
            'kapasitas'    => 'required|numeric|min:1',
        ];
    }

    public function index()
    {
        return response()->json([
            'message' => 'Daftar rak',
            'data'    => Zonasi::orderBy('id')->get(),
        ]);
    }

    public function show(Zonasi $zonasi)
    {
        return response()->json([
            'message' => 'Detail rak',
            'data'    => $zonasi,
        ]);
    }

    public function store(Request $request)
    {
        $zonasi = Zonasi::create($request->validate($this->rules()));

        return response()->json([
            'message' => 'Data rak berhasil ditambahkan',
            'data'    => $zonasi,
        ], 201);
    }

    public function update(Request $request, Zonasi $zonasi)
    {
        $zonasi->update($request->validate($this->rules()));

        return response()->json([
            'message' => 'Data rak berhasil diubah',
            'data'    => $zonasi,
        ]);
    }

    public function destroy(Zonasi $zonasi)
    {
        $zonasi->delete();

        return response()->json([
            'message' => 'Data rak berhasil dihapus',
        ]);
    }
}