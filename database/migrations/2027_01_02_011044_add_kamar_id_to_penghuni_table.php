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
        Schema::table('=penghuni', function (Blueprint $table) {
            $table->unsignedBigInteger('kamar_id')
            ->nullable();
            $table->foreign('kamar_id')
            ->references('id_kamar')->on('kamar')
            ->nullOnDelete();
            $table->string('no_kamar')->nullable ()->change();
             });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('=penghuni', function (Blueprint $table) {
            $table->dropConstrainedForeignInd('kamar_id');
        });
    }
};
