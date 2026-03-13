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
        Schema::create('combo', function (Blueprint $table) {
        $table->id();
        $table->string('ten_combo', 255);
        $table->text('mo_ta')->nullable();
        $table->decimal('gia_ban', 10, 2);
        $table->text('hinh_anh')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('combos');
    }
};
