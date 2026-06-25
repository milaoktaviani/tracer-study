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
    Schema::create('kuesioners', function (Blueprint $table) {
        $table->id();
        // Pastikan tipe data nis di sini SAMA PERSIS dengan di tabel alumnis
        $table->string('nis'); 
        $table->year('tahun_periode');
        $table->enum('status_alumni', ['Bekerja', 'Wirausaha', 'Studi', 'Belum Bekerja']);
        $table->boolean('is_selesai')->default(false);
        $table->timestamps();

        // Deklarasikan foreign key dengan benar
        $table->foreign('nis')->references('nis')->on('alumnis')->onDelete('cascade')->onUpdate('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuesioners');
    }
};
