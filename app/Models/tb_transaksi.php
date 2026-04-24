<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tb_transaksi extends Model
{
    /** @use HasFactory<\Database\Factories\TbTransaksiFactory> */
    use HasFactory;
protected $primaryKey = 'id_transaksi';
protected $fillable = ['id_produk', 'jumlah', 'total', 'tanggal'];



    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function produk()
    {
        return $this->belongsTo(tb_produk::class, 'id_produk','id');
        
    }
}
