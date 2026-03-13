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
        Schema::create('ghe', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_phong')->constrained('phong_chieu')->onDelete('cascade');
        $table->foreignId('id_loai_ghe')->constrained('loai_ghe')->onDelete('cascade');
        $table->string('hang', 5); // VD: A, B, C
        $table->integer('so'); // VD: 1, 2, 3
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ghes');
    }
};
