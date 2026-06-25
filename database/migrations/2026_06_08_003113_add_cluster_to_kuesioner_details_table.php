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
        Schema::table('kuesioner_details', function (Blueprint $table) {
            // Menambahkan kolom cluster setelah prodi_jenjang dan tipenya integer yang boleh kosong (nullable)
            $table->integer('cluster')->nullable()->after('prodi_jenjang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kuesioner_details', function (Blueprint $table) {
            // Menghapus kolom cluster jika migration di-rollback
            $table->dropColumn('cluster');
        });
    }
};