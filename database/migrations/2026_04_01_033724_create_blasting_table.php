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
        Schema::create('blasting', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('user', 'id')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('sumber_data');
            $table->string('detail_data', 50);
            $table->integer('berhasil')->default(0);
            $table->integer('valid')->default(0);
            $table->integer('tidak_valid')->default(0);
            $table->integer('total_data')->default(0);
            $table->integer('sisa_data')->default(0);
            $table->string('keterangan', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blasting');
    }
};
