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
        Schema::create('kuesioner_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuesioner_id')->constrained('kuesioners')->onDelete('cascade');
            
            // Data Bekerja & Wirausaha
            $table->string('masa_tunggu')->nullable();
            $table->integer('v_masa_tunggu')->nullable(); // Nilai 1,2,3
            
            $table->string('nama_instansi_usaha')->nullable();
            $table->string('jabatan_jenis_usaha')->nullable();
            $table->string('kontak_pendapatan')->nullable();
            
            $table->string('kesesuaian')->nullable();
            $table->integer('v_kesesuaian')->nullable(); // Nilai 0,1
            
            // Data Studi & Belum Bekerja
            $table->string('nama_univ_faktor')->nullable();
            $table->string('prodi_jenjang')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuesioner_details');
    }
};
