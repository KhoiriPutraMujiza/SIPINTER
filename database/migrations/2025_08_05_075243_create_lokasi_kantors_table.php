<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi_kantors', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kantor');
            $table->text('alamat');
            $table->string('telepon')->nullable();
            $table->foreignId('kab_kota_id')->nullable()->constrained('kab_kotas')->onDelete('set null');
            // Kolom kecamatan_id dihapus
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi_kantors');
    }
};
