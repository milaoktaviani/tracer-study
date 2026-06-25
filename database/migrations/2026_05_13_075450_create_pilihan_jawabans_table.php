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
    Schema::create('pilihan_jawabans', function (Blueprint $table) {
        $table->id();
        // Pastikan baris ini ada untuk menyambungkan ke master_pertanyaans
        $table->foreignId('master_pertanyaan_id')->constrained('master_pertanyaans')->onDelete('cascade');
        $table->string('teks_pilihan');
        $table->integer('bobot'); // Ini tempat nyimpen skor 0, 1, 2, 3 lu
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pilihan_jawabans');
    }
};
