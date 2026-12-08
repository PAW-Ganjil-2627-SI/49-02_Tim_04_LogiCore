<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Armada;
use Illuminate\Http\Request;

class ApiArmadaController extends Controller
{
    public function index()
    {
        $armada = Armada::all();

        return response()->json([
            'message' => 'Daftar armada',
            'data' => $armada,
        ]);
    }

    public function show($id)
    {
        $armada = Armada::find($id);

        if (!$armada) {
            return response()->json(['message' => 'Data armada tidak ditemukan'], 404);
        }

        return response()->json([
            'message' => 'Detail armada',
            'data' => $armada,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_seri' => 'required|unique:armada,nomor_seri',
            'jenis' => 'required|in:Forklift,Troli,Pick-up',
            'merek_model' => 'required',
            'kapasitas' => 'required|numeric|min:1',
            'lokasi' => 'required',
            'status' => 'required|in:Aktif,Maintenance,Rusak',
        ]);

        $armada = Armada::create($request->all());

        return response()->json([
            'message' => 'Data armada berhasil ditambah',
            'data' => $armada,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $armada = Armada::find($id);

        if (!$armada) {
            return response()->json(['message' => 'Data armada tidak ditemukan'], 404);
        }

        $request->validate([
            'nomor_seri' => 'required|unique:armada,nomor_seri,' . $id,
            'jenis' => 'required|in:Forklift,Troli,Pick-up',
            'merek_model' => 'required',
            'kapasitas' => 'required|numeric|min:1',
            'lokasi' => 'required',
            'status' => 'required|in:Aktif,Maintenance,Rusak',
        ]);

        $armada->update($request->all());

        return response()->json([
            'message' => 'Data armada berhasil diubah',
            'data' => $armada,
        ]);
    }

    public function destroy($id)
    {
        $armada = Armada::find($id);

        if (!$armada) {
            return response()->json(['message' => 'Data armada tidak ditemukan'], 404);
        }

        $armada->delete();

        return response()->json(['message' => 'Data armada berhasil dihapus']);
    }
}
