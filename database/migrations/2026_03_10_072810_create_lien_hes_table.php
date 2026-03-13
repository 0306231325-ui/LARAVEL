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
        Schema::create('lien_he', function (Blueprint $table) {
        $table->id();
        // Cho phép NULL nếu khách chưa đăng nhập vẫn muốn gửi form
        $table->foreignId('id_user')->nullable()->constrained('users')->nullOnDelete();
        
        $table->string('ho_ten', 100);
        $table->string('email', 100);
        $table->string('so_dien_thoai', 20)->nullable();
        $table->string('tieu_de', 255);
        $table->text('noi_dung');
        $table->tinyInteger('trang_thai')->default(0)->comment('0: Cho xu ly, 1: Da giai quyet');
        $table->text('ghi_chu_admin')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lien_hes');
    }
};
