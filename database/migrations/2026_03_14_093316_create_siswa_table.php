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
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_blasting');
            $table->string('sumber');
            $table->string('detail_data', 50);
            $table->string('informasi', 50);
            $table->string('nama_siswa', 50);
            $table->string('hp', 15)->unique();
            $table->string('hasil');
            $table->string('respon');
            $table->string('status');
            $table->string('jenis_market')->nullable();
            $table->string('keterangan', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
