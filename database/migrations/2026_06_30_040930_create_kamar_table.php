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
        Schema::create('kamar', function (Blueprint $table) {
            $table->integer('id_kamar', true);
            $table->string('nomor_kamar', 10);
            $table->string('lantai', 1);
            $table->integer('harga');
            $table->string('status_kamar', 20);
            $table->integer('urutan')->nullable()->default(0);
            $table->string('gambar')->nullable();
            $table->text('spesifikasi')->nullable();
            $table->text('fasilitas')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
