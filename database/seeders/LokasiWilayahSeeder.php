<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Provinsi;
use App\Models\KabKota;
use App\Models\LokasiKantor;

class LokasiWilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menonaktifkan pemeriksaan kunci asing sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate data lama
        LokasiKantor::truncate();
        KabKota::truncate();
        Provinsi::truncate();

        // Mengaktifkan kembali pemeriksaan kunci asing
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // === Provinsi Riau ===
        $provinsiRiau = Provinsi::create(['nama' => 'Riau']);

        KabKota::create(['nama' => 'Kota Pekanbaru', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Kampar', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kota Dumai', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Bengkalis', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Indragiri Hilir', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Indragiri Hulu', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Kuantan Singingi', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Pelalawan', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Rokan Hilir', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Rokan Hulu', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Siak', 'provinsi_id' => $provinsiRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Kepulauan Meranti', 'provinsi_id' => $provinsiRiau->id]);

        // === Provinsi Kepulauan Riau ===
        $provinsiKepRiau = Provinsi::create(['nama' => 'Kepulauan Riau']);

        KabKota::create(['nama' => 'Kota Batam', 'provinsi_id' => $provinsiKepRiau->id]);
        KabKota::create(['nama' => 'Kota Tanjungpinang', 'provinsi_id' => $provinsiKepRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Bintan', 'provinsi_id' => $provinsiKepRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Karimun', 'provinsi_id' => $provinsiKepRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Natuna', 'provinsi_id' => $provinsiKepRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Lingga', 'provinsi_id' => $provinsiKepRiau->id]);
        KabKota::create(['nama' => 'Kabupaten Kepulauan Anambas', 'provinsi_id' => $provinsiKepRiau->id]);
    }
}
