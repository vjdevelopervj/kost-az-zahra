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
        Schema::create('booking', function (Blueprint $table) {
            $table->integer('id_booking', true);
            $table->string('kode_booking', 20)->nullable()->unique();
            $table->date('tanggal_booking');
            $table->string('tanggal_masuk', 15);
            $table->string('status_booking', 100);
            $table->integer('id_penyewa')->index('id_penyewa');
            $table->integer('id_kamar')->index('id_kamar');
            $table->integer('id_admin')->nullable()->index('id_admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
