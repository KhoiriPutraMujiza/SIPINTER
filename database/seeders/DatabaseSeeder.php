<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleAndUserDataSeeder::class); 
        $this->call(LokasiWilayahSeeder::class); // Pastikan ini juga ada
    }
}