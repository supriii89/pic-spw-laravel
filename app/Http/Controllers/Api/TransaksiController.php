<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\tb_transaksi;
use App\Models\tb_produk;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{

    // 3. Detail satu transaksi

    public function index()
    {
        // Mengambil semua data dari tabel tb_transaksi
        // Jika kamu ingin menampilkan nama produknya juga, pastikan sudah buat Relasi di Model
       $transaksi = tb_transaksi::with('produk')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Riwayat Transaksi',
            'data'    => $transaksi
        ], 200);
    }
    public function show(string $id)
    {
        $transaksi = tb_transaksi::find($id);
        if ($transaksi) {
            return response()->json(['success' => true, 'data' => $transaksi], 200);
        }
        return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
    }

    // 4. Update transaksi (Biasanya jarang dipakai untuk kasir, tapi ini kodenya)
    public function update(Request $request, string $id)
    {
        $transaksi = tb_transaksi::find($id);
        if ($transaksi) {
            $transaksi->update($request->all());
            return response()->json(['message' => 'Berhasil Update'], 200);
        }
        return response()->json(['message' => 'Gagal Update'], 404);
    }

    // 5. Hapus Transaksi
    public function destroy(string $id)
    {
        $transaksi = tb_transaksi::find($id);
        if ($transaksi) {
            $transaksi->delete();
            return response()->json(['message' => 'Transaksi Dihapus'], 200);
        }
        return response()->json(['message' => 'Gagal Hapus'], 404);
    }

    public function store(Request $request)
{
    // Gunakan DB Transaction supaya kalau satu gagal, semua dibatalkan (aman)
    DB::beginTransaction();

    try {
        // 1. Simpan ke tb_transaksi (Induk)
        $transaksi = tb_transaksi::create([
            'Id_Transaksi' => $request->Id_Transaksi, // atau biarkan auto-increment
            'Tanggal'      => now(),
            'id_user'      => $request->id_user,
            'Total'        => $request->Total
        ]);

        // 2. Simpan ke detail_transaksi (Anak/Rincian)
        // Kita asumsikan data barang dikirim dalam bentuk array 'items'
        foreach ($request->items as $item) {
            DB::table('detail_transaksi')->insert([
                'id_Transaksi' => $transaksi->id, // Mengambil ID dari transaksi yg baru dibuat
                'id_produk'    => $item['id_produk'],
                'jumlah'       => $item['jumlah'],
                'subtotal'     => $item['subtotal']
            ]);

            // 3. Update Stok Produk (Opsional tapi penting buat kasir)
            $produk = tb_produk::find($item['id_produk']);
            if ($produk) {
                $produk->decrement('stok', $item['jumlah']);
            }
        }

        DB::commit();
        return response()->json(['success' => true, 'message' => 'Transaksi Berhasil Simpan'], 201);

    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['success' => false, 'message' => 'Gagal: ' . $e->getMessage()], 500);
    }
}
}
