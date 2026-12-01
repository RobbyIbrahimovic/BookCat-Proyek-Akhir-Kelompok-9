<?php

namespace App\Support;

use App\Models\Menu;
use Illuminate\Support\Str;

/** Logika gambar sama dengan halaman katalog (foto_menu di storage/public atau URL penuh). */
class MenuImage
{
    private const FALLBACK = 'https://images.unsplash.com/photo-1582716401301-b2407dc7563d?auto=format&fit=crop&w=600&q=80';

    public static function url(?Menu $menu): string
    {
        $foto = $menu?->foto_menu;

        if (! $foto) {
            return self::FALLBACK;
        }

        return Str::startsWith($foto, ['http://', 'https://']) ? $foto : asset('storage/' . $foto);
    }
}
