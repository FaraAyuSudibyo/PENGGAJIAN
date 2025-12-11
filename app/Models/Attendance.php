<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendance extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'attendances';

    protected $fillable = [
    'user_id',
    'tanggal',
    'jam_masuk',
    'jam_keluar',
    'keterangan',
    'alasan',
    ];


    // Relasi ke model User
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function Salary()
    {
        return $this->hasMany(\App\Models\Salary::class);
    }

}
