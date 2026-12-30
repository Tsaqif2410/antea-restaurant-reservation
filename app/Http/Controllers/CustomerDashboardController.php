<?php

namespace App\Http\Controllers;

// Import Model Reservation untuk mengambil data pemesanan.
use App\Models\Reservation;

// Import Auth untuk mengidentifikasi pengguna yang sedang login.
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Customer Dashboard Controller
|--------------------------------------------------------------------------
| Controller ini mengatur data pada dashboard pelanggan.
| Informasi yang ditampilkan meliputi jumlah reservasi berdasarkan
| status dan informasi reservasi terdekat yang masih aktif.
*/

class CustomerDashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard Index
    |--------------------------------------------------------------------------
    | Mengambil statistik reservasi milik pelanggan yang sedang login
    | dan mengirimkannya ke halaman dashboard.
    */

    public function index()
    {
        // Mengambil ID pengguna yang sedang login.
        $userId = Auth::id();

        // Menghitung seluruh reservasi milik pelanggan.
        $totalReservations = Reservation::where('user_id', $userId)
            ->count();

        // Menghitung jumlah reservasi dengan status pending.
        $pendingReservations = Reservation::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();

        // Menghitung jumlah reservasi dengan status confirmed.
        $confirmedReservations = Reservation::where('user_id', $userId)
            ->where('status', 'confirmed')
            ->count();

        // Menghitung jumlah reservasi dengan status cancelled.
        $cancelledReservations = Reservation::where('user_id', $userId)
            ->where('status', 'cancelled')
            ->count();

        /*
         * Mengambil satu reservasi terdekat milik pelanggan.
         * Hanya reservasi berstatus pending dan confirmed
         * yang diperhitungkan sebagai reservasi aktif.
         */

        $upcomingReservation = Reservation::with('restaurantTable')
            ->where('user_id', $userId)

            // Memfilter reservasi yang masih aktif.
            ->whereIn('status', ['pending', 'confirmed'])

            // Memastikan tanggal reservasi belum terlewat.
            ->where(function ($query) {
                $query->whereDate('reservation_date', '>', today())

                    // Jika tanggal reservasi hari ini,
                    // waktu selesai reservasi harus belum terlewat.
                    ->orWhere(function ($query) {
                        $query->whereDate('reservation_date', today())
                            ->where('end_time', '>', now()->format('H:i:s'));
                    });
            })

            // Mengurutkan berdasarkan tanggal dan waktu terdekat.
            ->orderBy('reservation_date')
            ->orderBy('start_time')

            // Mengambil satu reservasi pertama yang memenuhi kondisi.
            ->first();

        // Mengirim seluruh statistik dan reservasi terdekat
        // ke halaman dashboard pelanggan.
        return view('dashboard', compact(
            'totalReservations',
            'pendingReservations',
            'confirmedReservations',
            'cancelledReservations',
            'upcomingReservation'
        ));
    }
}
