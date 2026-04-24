<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class tb_produk extends Model
{
    /** @use HasFactory<\Database\Factories\TbProdukFactory> */
    use HasFactory;

   protected $primaryKey = 'id_produk';
protected $fillable = ['nama_produk', 'harga_beli', 'harga_jual', 'stok'];

    public function transaksis()
    {
        return $this->hasMany(tb_transaksi::class, 'produk_id');
    }
}
