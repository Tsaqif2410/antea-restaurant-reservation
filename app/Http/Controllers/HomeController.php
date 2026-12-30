<?php

namespace App\Http\Controllers;

// Import Model Menu untuk mengambil data menu dari database.
use App\Models\Menu;

/*
|--------------------------------------------------------------------------
| Home Controller
|--------------------------------------------------------------------------
| Controller ini menangani halaman utama ANTEA.
| Data menu yang tersedia diambil dari database
| untuk ditampilkan kepada pengunjung pada halaman Home.
*/

class HomeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Home Index
    |--------------------------------------------------------------------------
    | Mengambil maksimal enam menu yang tersedia,
    | kemudian mengirimkannya ke halaman utama aplikasi.
    */

    public function index()
    {
        // Mengambil data menu beserta informasi kategorinya.
        $menus = Menu::with('category')

            // Hanya menampilkan menu dengan status tersedia.
            ->where('is_available', true)

            // Mengurutkan menu berdasarkan data terbaru.
            ->latest()

            // Membatasi jumlah menu yang ditampilkan menjadi enam.
            ->take(6)

            // Menjalankan query dan mengambil hasilnya.
            ->get();

        // Mengirim data menu ke halaman utama ANTEA.
        return view('home', compact('menus'));
    }
}
