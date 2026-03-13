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
        Schema::create('banners', function (Blueprint $table) {
        $table->id();
        $table->string('tieu_de')->nullable(); // Tiêu đề banner
        $table->string('duong_dan_anh');       // Link hoặc path của ảnh
        $table->string('link_lien_ket')->nullable(); // Click vào banner thì nhảy đi đâu
        $table->integer('thu_tu')->default(0);  // Thứ tự hiển thị (0, 1, 2...)
        $table->boolean('trang_thai')->default(true); // Hiện hay ẩn banner
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
