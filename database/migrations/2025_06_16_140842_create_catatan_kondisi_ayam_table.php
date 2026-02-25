<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('catatan_kondisi_ayam', function (Blueprint $table) {
            $table->id('id_catatan');
            $table->unsignedBigInteger('id_kandang');
            $table->string('kesehatan'); // contoh: sehat, sakit, luka
            $table->string('pertumbuhan'); // contoh: normal, lambat
            $table->integer('jumlah_kematian')->default(0);
            $table->date('waktu');
            $table->timestamps();

            $table->foreign('id_kandang')->references('id_kandang')->on('kandang')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catatan_kondisi_ayam');
    }
};
