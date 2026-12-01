<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Model Menu memakai id_menu, nama_menu, deskripsi, harga, foto_menu, is_recommended,
 * tetapi migration menus di repo masih kosong (hanya id + timestamps).
 * Migration ini melengkapinya HANYA jika kolomnya belum ada dan tabel masih kosong,
 * jadi data menu yang sudah ada tidak pernah dihapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('menus')) {
            if (Schema::hasColumn('menus', 'nama_menu') || DB::table('menus')->count() > 0) {
                return;
            }
            Schema::drop('menus');
        }

        Schema::create('menus', function (Blueprint $table) {
            $table->id('id_menu');
            $table->string('nama_menu');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->string('foto_menu')->nullable();
            $table->boolean('is_recommended')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // sengaja kosong: tidak menghapus tabel menus milik modul katalog
    }
};
