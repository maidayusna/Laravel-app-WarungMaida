<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel tb_menu.
     */
    public function up(): void
    {
        Schema::create('tb_menu', function (Blueprint $table) {
            $table->id('menu_id'); // Menggunakan menu_id sebagai Primary Key
            $table->string('menu_nama', 100);
            $table->string('jenis_sambal', 50)->nullable(); // Nullable jika ada menu tanpa sambal
            $table->string('tambahan', 100)->nullable();
            $table->decimal('harga', 10, 2); // Presisi untuk nilai mata uang
            $table->timestamps(); // Menambahkan created_at dan updated_at
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_menu');
    }
};