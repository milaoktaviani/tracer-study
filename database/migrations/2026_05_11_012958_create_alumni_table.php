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
    // UBAH 'alumni' JADI 'alumnis'
    Schema::create('alumnis', function (Blueprint $table) {
        $table->id(); 
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        
        $table->string('nis')->unique(); // Ini udah bener ada unique-nya!
        $table->string('nama'); 
        $table->date('tgl_lahir');
        
        $table->foreignId('jurusan_id')->constrained('jurusans'); 
        
        $table->year('tahun_lulus');
        $table->string('no_hp')->nullable();
        $table->text('alamat')->nullable();
        
        $table->timestamps();
    });
}
};
