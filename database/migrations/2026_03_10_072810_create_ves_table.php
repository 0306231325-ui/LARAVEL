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
        Schema::create('ve', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_phieu_dat')->constrained('phieu_dat')->onDelete('cascade');
        $table->foreignId('id_suat_chieu')->constrained('suat_chieu')->onDelete('cascade');
        $table->foreignId('id_ghe')->constrained('ghe')->onDelete('cascade');
        
        $table->decimal('gia_mua', 10, 2)->comment('Gia chot luc mua');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ves');
    }
};
