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
        Schema::create('tin_tuc', function (Blueprint $table) {
        $table->id();
        $table->string('tieu_de', 255);
        $table->longText('noi_dung')->nullable();
        $table->text('hinh_anh')->nullable();
        $table->tinyInteger('loai_tin')->default(1)->comment('1: Khuyen mai, 2: Review');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tin_tucs');
    }
};
