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
        Schema::create('rap_chieu', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_tinh_thanh')->constrained('tinh_thanh')->onDelete('cascade');
        $table->string('ten_rap', 255);
        $table->text('dia_chi')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rap_chieus');
    }
};
