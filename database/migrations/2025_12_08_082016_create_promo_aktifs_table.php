<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('promo_aktifs', function (Blueprint $table) {
            $table->id();

            // Relasi ke menu
            $table->unsignedBigInteger('menu_id');

            // Relasi ke promo
            $table->unsignedBigInteger('promo_id');

            // Periode promo
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            $table->timestamps();

            // Foreign key
            $table->foreign('menu_id')
                ->references('id')->on('menu')
                ->onDelete('cascade');

            $table->foreign('promo_id')
                ->references('id')->on('promo')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promo_aktifs');
    }
};
