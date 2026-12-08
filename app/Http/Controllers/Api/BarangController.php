<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_barang' => 'required|string|max:255',
            'spesifikasi' => 'nullable|string',
            'warna'       => 'nullable|string|max:100',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'satuan'      => 'required|string|max:50',
        ];
    }

    public function index()
    {
        return response()->json([
            'message' => 'Daftar barang',
            'data'    => Barang::all(),
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'message' => 'Detail barang',
            'data'    => Barang::findOrFail($id),
        ]);
    }

    public function store(Request $request)
    {
        $barang = Barang::create($request->validate($this->rules()));

        return response()->json([
            'message' => 'Barang berhasil ditambahkan',
            'data'    => $barang,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->update($request->validate($this->rules()));

        return response()->json([
            'message' => 'Barang berhasil diubah',
            'data'    => $barang,
        ]);
    }

    public function destroy($id)
    {
        Barang::findOrFail($id)->delete();

        return response()->json(['message' => 'Barang berhasil dihapus']);
    }
}