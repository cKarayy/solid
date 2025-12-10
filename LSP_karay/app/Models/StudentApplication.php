<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentApplication extends Model
{
    protected $fillable = [
        'calon_mahasiswa_id',
        'full_name',
        'national_id',
        'place_of_birth',
        'date_of_birth',
        'gender',
        'religion',
        'phone_number',
        'address',
        'email',
        'school_name',
        'graduation_year',
        'faculty_id',
        'major_id',
        'ijazah_path',
        'kk_path',
        'photo_path',
    ];

    public function calonMahasiswa()
    {
        return $this->belongsTo(CalonMahasiswa::class);
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function payment()
    {
        return $this->hasMany(Payment::class, 'student_application_id');
    }
}
