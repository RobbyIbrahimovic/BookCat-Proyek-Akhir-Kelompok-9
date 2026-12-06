<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Khusus APP_ENV=local: otomatis login sebagai user pertama (atau membuat user demo jika belum ada)
 * supaya halaman /pemesanan bisa dicoba sebelum modul login tim selesai.
 * Di luar local, routes memakai middleware `auth` biasa.
 */
class LocalDemoLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            $user = User::where('role', 'customer')->first() ?? User::factory()->create([
                'name' => 'Customer Demo',
                'email' => 'customer@bookcat.test', // password: password
                'role' => 'customer',
            ]);
            Auth::login($user);
        }

        return $next($request);
    }
}
