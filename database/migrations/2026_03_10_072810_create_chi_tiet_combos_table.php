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
        Schema::create('chi_tiet_combo', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_phieu_dat')->constrained('phieu_dat')->onDelete('cascade');
        $table->foreignId('id_combo')->constrained('combo')->onDelete('cascade');
        
        $table->integer('so_luong')->default(1);
        $table->decimal('gia_mua', 10, 2);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_combos');
    }
};
