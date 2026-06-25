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
        Schema::create('master_pertanyaans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pertanyaan')->nullable(); // Misal: X1, X2, X3
            $table->string('kategori'); // Kita buat string biasa biar fleksibel
            $table->text('teks_pertanyaan');
            $table->string('tipe_input')->default('radio'); // Default radio buat kuesioner skor
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_pertanyaans');
    }
};
