<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\tb_produk;
// Import model lainnya jika diperlukan nanti

class ProdukController extends Controller
{
    // 1. Menampilkan Semua Produk
    public function index()
    {
        $produk = tb_produk::all();
        return response()->json([
            'success' => true,
            'message' => 'Daftar Produk',
            'data' => $produk
        ], 200);
    }

    // 2. Menambah Produk Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
            'stok'        => 'required|numeric',
        ]);

        $produk = tb_produk::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Produk Berhasil Ditambahkan',
            'data'    => $produk
        ], 201);
    }

    // 3. Menampilkan Satu Produk Secara Detail
    public function show(string $id)
    {
        $produk = tb_produk::find($id);

        if ($produk) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Produk',
                'data'    => $produk
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Produk Tidak Ditemukan',
        ], 404);
    }

    // 4. Mengubah/Update Data Produk
   public function update(Request $request, string $id)
{
    // 1. Cari produknya berdasarkan ID yang dikirim di URL
    $produk = tb_produk::find($id);

    // 2. Kalau tidak ketemu, kasih tau error
    if (!$produk) {
        return response()->json(['message' => 'Produk tidak ditemukan'], 404);
    }

    // 3. Kalau ketemu, update datanya
    $produk->update($request->all());

    return response()->json([
        'success' => true,
        'message' => 'Data Berhasil Diperbarui',
        'data'    => $produk
    ], 200);
}

    // 5. Menghapus Produk
    public function destroy(string $id)
    {
        $produk = tb_produk::find($id);

        if (!$produk) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk Berhasil Dihapus',
        ], 200);
    }
}
