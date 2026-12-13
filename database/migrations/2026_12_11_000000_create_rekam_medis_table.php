<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id();
            $table->string('id_pasien', 30)->unique();
            $table->string('gambar');
            $table->string('nama_pasien', 120);
            $table->text('diagnosa');
            $table->string('dokter', 120);
            $table->date('tanggal_kunjungan')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};
