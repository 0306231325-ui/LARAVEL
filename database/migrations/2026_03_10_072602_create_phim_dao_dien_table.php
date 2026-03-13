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
        Schema::create('phim_dao_dien', function (Blueprint $table) {
        $table->foreignId('id_phim')->constrained('phim')->onDelete('cascade');
        $table->foreignId('id_dao_dien')->constrained('dao_dien')->onDelete('cascade');
        
        // Tạo khóa chính kép từ 2 cột này
        $table->primary(['id_phim', 'id_dao_dien']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phim_dao_dien');
    }
};
