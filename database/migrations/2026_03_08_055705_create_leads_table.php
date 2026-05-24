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
        Schema::create('leads', function (Blueprint $table) {
            $table->id('leads_id');
            $table->foreignId('user_id')->constrained('user', 'id')->onDelete('cascade');
            $table->date('tanggal_awal');
            $table->string('hp', 15)->unique();
            $table->string('informasi', 25);
            $table->string('status', 15);
            $table->string('keterangan', 50)->nullable();
            $table->string('sumber');
            $table->string('followup', 5)->nullable();
            $table->date('tanggal_followup')->nullable();
            $table->string('jenis_market');
            // $table->string('revenue', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
