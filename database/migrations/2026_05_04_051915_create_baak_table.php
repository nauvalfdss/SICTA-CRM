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
        Schema::create('baak', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('sumber_data', 50);
            $table->string('detail_data', 50);
            $table->string('informasi', 50);
            $table->string('total_data', 10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('baak');
    }
};
