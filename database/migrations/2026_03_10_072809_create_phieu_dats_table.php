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
        Schema::create('phieu_dat', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
        
        $table->string('ma_phieu', 50)->unique();
        $table->decimal('tong_tien', 12, 2);
        $table->string('phuong_thuc_tt', 50)->default('Thanh toan tai rap');
        $table->tinyInteger('trang_thai')->default(0)->comment('0: Dang giu, 1: Da thanh toan, 2: Da huy');
        $table->dateTime('thoi_gian_dat')->useCurrent();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phieu_dats');
    }
};
