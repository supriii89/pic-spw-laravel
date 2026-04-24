<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

           Schema::create('tb_transaksis', function (Blueprint $table) {
    $table->id('id_transaksi');
    $table->dateTime('tanggal_transaksi');
    $table->integer('total_harga');
    $table->integer('bayar');
    $table->integer('kembali');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_transaksis');
    }
};
