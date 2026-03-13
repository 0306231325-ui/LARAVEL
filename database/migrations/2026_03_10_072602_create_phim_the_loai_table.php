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
        Schema::create('phim_the_loai', function (Blueprint $table) {
        $table->foreignId('id_phim')->constrained('phim')->onDelete('cascade');
        $table->foreignId('id_the_loai')->constrained('the_loai')->onDelete('cascade');
        
        $table->primary(['id_phim', 'id_the_loai']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phim_the_loai');
    }
};
