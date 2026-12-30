<?php

namespace App\Http\Controllers\Admin;

// Import Controller utama dan Model yang dibutuhkan.
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Reservation;
use App\Models\RestaurantTable;

/*
|--------------------------------------------------------------------------
| Admin Dashboard Controller
|--------------------------------------------------------------------------
| Controller ini mengelola data ringkasan pada dashboard administrator.
| Informasi yang ditampilkan meliputi jumlah menu, kategori, meja,
| seluruh reservasi, reservasi pending, dan reservasi terbaru.
*/

class DashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard Index
    |--------------------------------------------------------------------------
    | Mengambil statistik keseluruhan data restoran dari database
    | untuk ditampilkan pada halaman dashboard administrator.
    */

    public function index()
    {
        // Menghitung seluruh menu yang tersimpan di database.
        $totalMenus = Menu::count();

        // Menghitung seluruh kategori menu.
        $totalCategories = Category::count();

        // Menghitung seluruh meja restoran.
        $totalTables = RestaurantTable::count();

        // Menghitung seluruh reservasi dari semua pelanggan.
        $totalReservations = Reservation::count();

        // Menghitung reservasi yang masih menunggu konfirmasi admin.
        $pendingReservations = Reservation::where('status', 'pending')
            ->count();

        // Mengambil lima reservasi terbaru beserta data pelanggan
        // dan informasi meja restoran.
        $recentReservations = Reservation::with(['user', 'restaurantTable'])
            ->latest()
            ->take(5)
            ->get();

        // Mengirim seluruh data statistik ke halaman dashboard admin.
        return view('admin.dashboard', compact(
            'totalMenus',
            'totalCategories',
            'totalTables',
            'totalReservations',
            'pendingReservations',
            'recentReservations'
        ));
    }
}
