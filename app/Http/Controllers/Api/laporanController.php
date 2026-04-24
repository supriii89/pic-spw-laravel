<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class laporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */

  public function index()
{
    $dataLaporan = DB::table('detail_transaksis')
        ->join('tb_produks', 'detail_transaksis.id_produk', '=', 'tb_produks.id_produk')
        ->join('tb_transaksis', 'detail_transaksis.id_Transaksi', '=', 'tb_transaksis.Id_Transaksi')
        ->select(
            'tb_transaksis.*',
            'tb_produks.nama_produk',
            'detail_transaksis.*'
        )
        // Hapus atau komen dulu orderBy ini untuk ngetes kolom apa yang sebenarnya ada
        // ->orderBy('tb_transaksis.tanggal', 'desc')
        ->get();

    return response()->json([
        'success' => true,
        'message' => 'Laporan Penjualan Berhasil Diambil',
        'data'    => $dataLaporan
    ], 200);
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }




}
