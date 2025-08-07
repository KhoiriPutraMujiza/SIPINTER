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
        Schema::create('datausers', function (Blueprint $table) {
            $table->id();
            
            // Kolom untuk data user
            $table->string('nip')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('office_unit')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('position')->nullable();
            $table->boolean('is_active')->default(true);
            
            // Kunci asing untuk relasi ke tabel 'roles'
            $table->foreignId('role_id')->nullable()->constrained('roles')->onDelete('set null');
            
            // Kolom bawaan Laravel
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('datausers');
    }
};
