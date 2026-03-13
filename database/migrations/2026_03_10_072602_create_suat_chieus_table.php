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
        Schema::create('suat_chieu', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_phim')->constrained('phim')->onDelete('cascade');
        $table->foreignId('id_phong')->constrained('phong_chieu')->onDelete('cascade');
        
        $table->dateTime('thoi_gian_chieu');
        $table->decimal('gia_ve_co_ban', 10, 2)->comment('Giá gốc của suất chiếu');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suat_chieus');
    }
};
