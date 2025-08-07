<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiKantor extends Model
{
    use HasFactory;

    protected $table = 'lokasi_kantors';

    protected $fillable = [
        'nama_kantor',
        'alamat',
        'telepon',
        'kab_kota_id',
    ];

    public function kabKota()
    {
        return $this->belongsTo(KabKota::class, 'kab_kota_id');
    }
}
