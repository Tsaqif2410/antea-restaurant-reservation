<?php

namespace App\Http\Middleware;

// Import class yang dibutuhkan untuk menangani request.
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/*
|--------------------------------------------------------------------------
| Admin Middleware
|--------------------------------------------------------------------------
| Middleware ini digunakan untuk membatasi akses halaman administrator.
| Hanya pengguna yang sudah login dan memiliki role admin
| yang diperbolehkan melanjutkan permintaan ke halaman tersebut.
*/

class AdminMiddleware
{
    /*
    |--------------------------------------------------------------------------
    | Handle Request
    |--------------------------------------------------------------------------
    | Memeriksa autentikasi dan hak akses pengguna sebelum
    | permintaan diteruskan ke Controller.
    */

    public function handle(Request $request, Closure $next): Response
    {
        // Memeriksa apakah pengguna belum login
        // atau tidak memiliki role sebagai administrator.
        if (!auth()->check() || auth()->user()->role !== 'admin') {

            // Menghentikan akses dan menampilkan HTTP 403 Forbidden.
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Jika pengguna memenuhi persyaratan,
        // permintaan diteruskan ke proses berikutnya.
        return $next($request);
    }
}
