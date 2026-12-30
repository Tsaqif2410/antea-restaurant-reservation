
<?php

// Import Controller untuk menangani setiap proses aplikasi.
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReservationController;

// Import Controller khusus administrator.
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
| Route berikut dapat diakses oleh pengunjung tanpa harus login.
*/

// Halaman utama ANTEA.
Route::get('/', [HomeController::class, 'index'])->name('home');

// Menampilkan daftar menu dan detail menu yang dipilih.
Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
Route::get('/menus/{menu}', [MenuController::class, 'show'])->name('menus.show');

/*
|--------------------------------------------------------------------------
| Dashboard Pelanggan
|--------------------------------------------------------------------------
| Hanya pengguna yang sudah login dan terverifikasi yang dapat mengaksesnya.
*/

Route::get('/dashboard', [CustomerDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Pengelolaan Profil Pengguna
|--------------------------------------------------------------------------
| Middleware auth memastikan hanya pengguna yang sudah login
| yang dapat melihat dan mengubah informasi profil.
*/

Route::middleware('auth')->group(function () {

    // Menampilkan halaman edit profil.
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Memproses perubahan informasi profil.
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Menghapus akun pengguna.
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Reservasi Pelanggan
|--------------------------------------------------------------------------
| Seluruh route reservasi pelanggan memerlukan autentikasi.
*/

Route::middleware('auth')->group(function () {

    // Menampilkan formulir untuk membuat reservasi baru.
    Route::get('/reservations/create', [ReservationController::class, 'create'])
        ->name('reservations.create');

    // Memproses dan menyimpan data reservasi pelanggan.
    Route::post('/reservations', [ReservationController::class, 'store'])
        ->name('reservations.store');

    // Menampilkan riwayat reservasi milik pelanggan.
    Route::get('/reservations', [ReservationController::class, 'index'])
        ->name('reservations.index');

    // Menampilkan tiket sebagai bukti reservasi.
    Route::get('/reservations/{reservation}/ticket', [ReservationController::class, 'ticket'])
        ->name('reservations.ticket');

    // Memproses pembatalan reservasi pelanggan.
    Route::patch('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])
        ->name('reservations.cancel');
});

/*
|--------------------------------------------------------------------------
| Halaman Administrator
|--------------------------------------------------------------------------
| Middleware auth memastikan admin sudah login.
| Middleware admin membatasi akses hanya untuk administrator.
| Prefix admin membuat seluruh URL diawali /admin.
| Name admin. membuat nama route diawali admin.
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Menampilkan dashboard administrator.
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Mengelola data menu menggunakan resource controller.
        // Laravel menyediakan route CRUD secara otomatis.
        Route::resource('/menus', AdminMenuController::class);

        // Menampilkan kalender reservasi.
        Route::get('/calendar', [AdminReservationController::class, 'calendar'])
            ->name('calendar');

        // Mengirim data reservasi ke tampilan FullCalendar.
        Route::get('/calendar/events', [AdminReservationController::class, 'calendarEvents'])
            ->name('calendar.events');

        // Menampilkan seluruh data reservasi pelanggan.
        Route::get('/reservations', [AdminReservationController::class, 'index'])
            ->name('reservations.index');

        // Menampilkan detail reservasi yang dipilih admin.
        Route::get('/reservations/{reservation}', [AdminReservationController::class, 'show'])
            ->name('reservations.show');

        // Memproses perubahan status reservasi oleh admin.
        Route::patch('/reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus'])
            ->name('reservations.updateStatus');
    });

/*
|--------------------------------------------------------------------------
| Routing Autentikasi
|--------------------------------------------------------------------------
| Memuat route bawaan Laravel Breeze untuk login, registrasi,
| logout, dan proses autentikasi lainnya.
*/

require __DIR__.'/auth.php';
