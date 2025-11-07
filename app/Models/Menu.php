<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menus';

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'harga',
        'stok',
        'foto',
        'kategori_id',
    ];

    // Relasi ke TransaksiDetail (satu menu bisa ada di banyak detail transaksi)
    public function transaksiDetail()
    {
        return $this->hasMany(TransaksiDetail::class, 'menu_id');
    }

    // Relasi ke Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // 🔹 Mutator otomatis buat slug
    public static function boot()
    {
        parent::boot();

        static::creating(function ($menu) {
            if (empty($menu->slug)) {
                $menu->slug = Str::slug($menu->nama);
            }
        });

        static::updating(function ($menu) {
            if (empty($menu->slug)) {
                $menu->slug = Str::slug($menu->nama);
            }
        });
    }
};