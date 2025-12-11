<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryTransaction extends Model
{
    protected $fillable = [
        'salary_id',
        'user_id',
        'gaji_pokok',
        'tunjangan_bpjs',
        'potongan',
        'total',
        'status',
        'paid_at',
    ];

    protected $casts = [
    'paid_at' => 'datetime',
    ];


    public function salary()
    {
        return $this->belongsTo(Salary::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
