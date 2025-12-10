<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class CalonMahasiswa extends Authenticatable
{
    protected $table = 'calon_mahasiswa';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'status_verifikasi',
        'role'
    ];

    protected $hidden = [
        'password',
    ];

    public function application()
    {
        return $this->hasOne(StudentApplication::class, 'calon_mahasiswa_id');
    }

}

