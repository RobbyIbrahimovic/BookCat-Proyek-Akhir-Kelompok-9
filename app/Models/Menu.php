<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * STUB sementara untuk menguji modul pemesanan.
 * Hapus/ganti jika modul Menu anggota tim lain sudah di-merge.
 */
class Menu extends Model
{
    protected $fillable = ['name', 'description', 'price', 'is_available'];

    protected $casts = ['price' => 'decimal:2', 'is_available' => 'boolean'];
}
