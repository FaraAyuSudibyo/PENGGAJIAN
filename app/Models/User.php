<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'keterangan',
        'aksi'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'gaji_pokok' => 'decimal:2',
    ];

    // Relasi dengan Absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'user_id');
    }

    // Relasi dengan Gaji
    public function gaji()
    {
        return $this->hasMany(Gaji::class, 'user_id');
    }

    // Relasi dengan Tunjangan
    public function tunjangan()
    {
        return $this->hasMany(Tunjangan::class, 'user_id');
    }

    // public function potongan()
    // {
    //     return $this->hasMany(Potongan::class, 'user_id');
    // }

    // public function getNamaLengkapAttribute()
    // {
    //     return ucwords(strtolower($this->nama));
    // }

    // Scope untuk filter status aktif
    // public function scopeAktif($query)
    // {
    //     return $query->where('status', 'aktif');
    // }

    // Scope untuk filter departemen
    // public function scopeDepartemen($query, $departemen)
    // {
    //     return $query->where('departemen', $departemen);
    // }

     public function profil()
    {
        return $this->hasOne(\App\Models\Profil::class);
    }

    public function attendances()
    {
        return $this->hasMany(\App\Models\Attendance::class, 'user_id');
    }

    public function salary()
    {
        return $this->hasMany(\App\Models\Salary::class);
    }
}
