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
        Schema::create('phim_dien_vien', function (Blueprint $table) {
        $table->foreignId('id_phim')->constrained('phim')->onDelete('cascade');
        $table->foreignId('id_dien_vien')->constrained('dien_vien')->onDelete('cascade');
        
        $table->primary(['id_phim', 'id_dien_vien']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phim_dien_vien');
    }
};
