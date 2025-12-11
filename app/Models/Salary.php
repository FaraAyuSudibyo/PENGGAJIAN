<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Salary extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'salaries';
    protected $fillable = [
    'user_id',
    'bulan',
    'gaji_pokok',
    'tunjangan_bpjs',
    'potongan',
    'total'
    ];


    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function attendance()
    {
        return $this->belongsTo(\App\Models\Attendance::class);
    }

    public function transaction()
    {
        return $this->hasOne(SalaryTransaction::class);
    }

    
}
