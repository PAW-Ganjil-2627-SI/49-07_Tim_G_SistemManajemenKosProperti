<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('ttl', 100);
            $table->string('jobdesk', 50);
            $table->unsignedTinyInteger('usia');
            $table->string('no_telepon', 20);
            $table->string('area_kerja', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
