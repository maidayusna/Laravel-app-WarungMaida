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
        Schema::create('tb_transaksi', function (Blueprint $table) {
            $table->id('transaksi_id');
            
            // Relasi ke tb_menu
            // constrained() akan mencari tabel 'tb_menu' dan kolom 'menu_id' secara otomatis
            $table->foreignId('menu_id')
                  ->constrained('tb_menu', 'menu_id')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');

            $table->string('metode_pembayaran', 50);
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 10, 2);
            
            // Raw Expression untuk total_bayar (jumlah * harga_satuan)
            $table->decimal('total_bayar', 10, 2)
                  ->storedAs('jumlah * harga_satuan'); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_transaksi');
    }
};