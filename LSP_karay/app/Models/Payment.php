<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'student_application_id',
        'amount',
        'bank_name',
        'university_account_number',
        'university_account_holder',
        'deadline',
        'payer_account_number',
        'payer_account_name',
        'payment_date',
        'receipt_path',
        'status',
    ];

    public function application()
    {
        return $this->belongsTo(StudentApplication::class, 'student_application_id');
    }

    public function student()
    {
        return $this->belongsTo(\App\Models\CalonMahasiswa::class, 'calon_mahasiswa_id');
    }

}