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
        Schema::create('tb_history', function (Blueprint $table) {
            $table->id('history_id');
            
            // Relasi ke tb_menu dengan set null saat dihapus
            $table->foreignId('menu_id')
                  ->nullable() 
                  ->constrained('tb_menu', 'menu_id')
                  ->onUpdate('cascade')
                  ->onDelete('set null');

            $table->integer('jumlah_terjual');
            $table->decimal('total_harga', 10, 2);
            $table->date('tanggal')->useCurrent(); // Default tanggal hari ini
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_history');
    }
};