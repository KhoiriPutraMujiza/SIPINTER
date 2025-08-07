<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Datauser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RoleAndUserDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menonaktifkan pemeriksaan kunci asing sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Hapus data lama untuk menghindari duplikasi saat seeding berulang
        Datauser::truncate(); // Datauser merujuk ke Role
        Role::truncate();     // Role tidak merujuk ke tabel lain yang akan di-truncate di sini

        // Mengaktifkan kembali pemeriksaan kunci asing
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Buat Role Admin
        $adminRole = Role::create([
            'name' => 'Admin',
            'description' => 'Administrator with full access to the system.'
        ]);

        // 2. Buat Role Operator
        $operatorRole = Role::create([
            'name' => 'Operator',
            'description' => 'User with limited access, typically for daily operations.'
        ]);

        // 3. Buat Role Supervisor
        $supervisorRole = Role::create([
            'name' => 'Supervisor',
            'description' => 'User with supervisory privileges.'
        ]);

        // 4. Buat User Admin Pertama
        Datauser::create([
            'nip' => '1234567890', // NIP untuk login
            'name' => 'Admin SIPINTER',
            'email' => 'admin@gmail.com', // Email ini tidak digunakan untuk login, hanya sebagai atribut
            'password' => Hash::make('password'), // Password default adalah 'password'
            'office_unit' => 'Kantor Pusat',
            'phone_number' => '08123456789',
            'position' => 'System Administrator',
            'is_active' => true,
            'role_id' => $adminRole->id, // Kaitkan user ini dengan role Admin
        ]);

        // Opsional: Buat beberapa user contoh lain
        Datauser::create([
            'nip' => '1111111111',
            'name' => 'Operator Contoh',
            'email' => 'operator@gmail.com',
            'password' => Hash::make('password'),
            'office_unit' => 'Cabang Utama',
            'phone_number' => '08111111111',
            'position' => 'Customer Service',
            'is_active' => true,
            'role_id' => $operatorRole->id,
        ]);

        Datauser::create([
            'nip' => '2222222222',
            'name' => 'Supervisor Contoh',
            'email' => 'supervisor@gmail.com',
            'password' => Hash::make('password'),
            'office_unit' => 'Divisi Operasional',
            'phone_number' => '08222222222',
            'position' => 'Supervisor',
            'is_active' => true,
            'role_id' => $supervisorRole->id,
        ]);
    }
}
