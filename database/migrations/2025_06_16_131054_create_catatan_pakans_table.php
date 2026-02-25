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
        Schema::create('catatan_pakan', function (Blueprint $table) {
            $table->id('id_catatan'); // primary key
            $table->unsignedBigInteger('id_pakan'); // foreign key ke tabel pakan
            $table->string('jenis_pakan');
            $table->integer('jumlah');
            $table->timestamp('waktu');
            $table->timestamps();

            $table->foreign('id_pakan')->references('id_pakan')->on('pakan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catatan_pakans');
    }
};
