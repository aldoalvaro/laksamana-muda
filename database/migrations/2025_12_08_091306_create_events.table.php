<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabel events (tanpa foto_event)
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('nama_event');
            $table->string('deskripsi');
            $table->string('lokasi');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('tipe_event');
            $table->json('nama_artis')->nullable();
            $table->timestamps();
        });

        // Tabel foto_events (relasi one-to-many)

    }

    public function down()
    {
        Schema::dropIfExists('foto_events');
        Schema::dropIfExists('events');
    }
};
