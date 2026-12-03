<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->id('id_kamar');
            $table->string('kode_kamar', 50)->unique();
            $table->string('tipe', 20);              // Standard | Deluxe | Premium
            $table->decimal('panjang', 5, 2);
            $table->decimal('lebar', 5, 2);
            $table->unsignedInteger('harga_sewa');
            $table->string('status', 20)->default('Tersedia'); // Tersedia | Terisi
            $table->string('fasilitas')->nullable(); // "Kasur, Lemari, WiFi"
            $table->text('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
