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
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('sumber_data');
            $table->string('detail_data');
            $table->string('informasi', 50);
            $table->string('nama_alumni', 50);
            $table->string('hp', 15);
            $table->string('email_alumni');
            $table->date('tanggal_yudisium');
            $table->string('hasil_validasi');
            $table->string('respon_responden');
            $table->string('status_registrasi');
            $table->string('jenis_market');
            $table->string('keterangan', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
