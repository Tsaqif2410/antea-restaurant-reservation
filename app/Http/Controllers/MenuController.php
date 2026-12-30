<?php

namespace App\Http\Controllers;

// Import Model Menu untuk mengambil data menu dari database.
use App\Models\Menu;

/*
|--------------------------------------------------------------------------
| Menu Controller
|--------------------------------------------------------------------------
| Controller ini menangani tampilan menu untuk pelanggan
| dan pengunjung ANTEA, meliputi daftar menu dan detail menu.
| Pengelolaan CRUD menu dilakukan melalui Admin Menu Controller.
*/

class MenuController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Menu Index
    |--------------------------------------------------------------------------
    | Mengambil seluruh menu yang tersedia beserta kategorinya
    | untuk ditampilkan pada halaman daftar menu pelanggan.
    */

    public function index()
    {
        // Mengambil data menu beserta informasi kategori.
        $menus = Menu::with('category')

            // Hanya menampilkan menu yang tersedia untuk dipesan.
            ->where('is_available', true)

            // Mengurutkan menu berdasarkan data terbaru.
            ->latest()

            // Menjalankan query dan mengambil seluruh hasilnya.
            ->get();

        // Mengirim data menu ke halaman daftar menu.
        return view('menus.index', compact('menus'));
    }

    /*
    |--------------------------------------------------------------------------
    | Menu Detail
    |--------------------------------------------------------------------------
    | Menampilkan informasi lengkap dari satu menu yang dipilih.
    */

    public function show(Menu $menu)
    {
        // Memastikan menu yang dipilih masih tersedia.
        // Jika tidak tersedia, sistem menampilkan halaman 404.
        if (!$menu->is_available) {
            abort(404);
        }

        // Mengambil informasi kategori yang berhubungan dengan menu.
        $menu->load('category');

        // Mengirim data menu ke halaman detail.
        return view('menus.show', compact('menu'));
    }
}
