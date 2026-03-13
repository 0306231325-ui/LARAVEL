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
        Schema::create('phim', function (Blueprint $table) {
        $table->id();
        $table->string('ten_phim', 255);
        $table->integer('thoi_luong')->comment('Tinh bang phut');
        $table->text('mo_ta')->nullable();
        $table->text('poster')->nullable();
        $table->date('ngay_khoi_chieu')->nullable();
        $table->tinyInteger('trang_thai')->default(1)->comment('0: Ngung chieu, 1: Dang chieu, 2: Sap chieu');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phims');
    }
};
