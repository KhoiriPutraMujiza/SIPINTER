<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Untuk otentikasi
use App\Models\Role;

class Datauser extends Authenticatable
{
    use HasFactory;

    protected $table = 'datausers';

    protected $fillable = [
        'nip',
        'name',
        'email',
        'password',
        'office_unit',
        'phone_number',
        'position',
        'is_active',
        'role_id',
    ];

    /**
     * Relasi ke model Role (many-to-one)
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
