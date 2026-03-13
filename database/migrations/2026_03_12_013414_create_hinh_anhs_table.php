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
        Schema::create('hinh_anhs', function (Blueprint $table) {
        $table->id();
        $table->string('duong_dan_anh');
        
        // Hai dòng này cực quan trọng để dùng chung cho Phim, Diễn viên...
        $table->unsignedBigInteger('imageable_id');   // ID của cái cần chứa ảnh (ví dụ ID phim)
        $table->string('imageable_type');             // Tên bảng (ví dụ 'App\Models\Phim')
        
        $table->string('loai_anh')->nullable();       // Ví dụ: 'poster', 'thumbnail', 'gallery'
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hinh_anhs');
    }
};
