<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // kolom yang boleh di-mass-assign
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // kita masukkan role supaya bisa assign lewat seeder/controller
    ];

    // hidden fields
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // helper sederhana untuk cek role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPegawai(): bool
    {
        return $this->role === 'pegawai';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // relasi: user (sebagai pegawai) punya banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
