<?php

// Import class konfigurasi utama Laravel.
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Application Configuration
|--------------------------------------------------------------------------
| File ini digunakan untuk mengatur konfigurasi utama aplikasi Laravel,
| termasuk routing, middleware, dan penanganan exception.
*/

return Application::configure(basePath: dirname(__DIR__))

    /*
    |--------------------------------------------------------------------------
    | Routing Configuration
    |--------------------------------------------------------------------------
    | Menentukan lokasi file routing yang digunakan aplikasi.
    */

    ->withRouting(
        // Mengatur route untuk halaman web.
        web: __DIR__.'/../routes/web.php',

        // Mengatur route untuk perintah console.
        commands: __DIR__.'/../routes/console.php',

        // Menentukan endpoint pemeriksaan kesehatan aplikasi.
        health: '/up',
    )

    /*
    |--------------------------------------------------------------------------
    | Middleware Configuration
    |--------------------------------------------------------------------------
    | Mendaftarkan alias middleware agar dapat digunakan
    | dengan nama yang lebih sederhana pada file routing.
    */

    ->withMiddleware(function (Middleware $middleware): void {

        // Mendaftarkan AdminMiddleware dengan alias 'admin'.
        // Alias ini digunakan untuk membatasi akses halaman administrator.
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })

    /*
    |--------------------------------------------------------------------------
    | Exception Configuration
    |--------------------------------------------------------------------------
    | Mengatur bagaimana Laravel menentukan format respons
    | ketika terjadi exception atau kesalahan pada aplikasi.
    */

    ->withExceptions(function (Exceptions $exceptions): void {

        // Menggunakan format JSON untuk request API
        // atau request yang secara eksplisit mengharapkan JSON.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })

    // Menyelesaikan proses konfigurasi dan membuat aplikasi Laravel.
    ->create();
