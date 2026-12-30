<?php

namespace App\Http\Controllers\Admin;

// Import Controller utama dan Model yang digunakan.
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\ReservationStatusLog;

// Import fasilitas Laravel.
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/*
|--------------------------------------------------------------------------
| Admin Reservation Controller
|--------------------------------------------------------------------------
| Controller ini menangani pengelolaan reservasi oleh administrator,
| mulai dari melihat daftar reservasi, kalender, detail reservasi,
| hingga memperbarui status dan mencatat riwayat perubahannya.
*/

class ReservationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Reservation Index
    |--------------------------------------------------------------------------
    | Mengambil dan menampilkan seluruh data reservasi
    | beserta informasi pelanggan dan meja restoran.
    */

    public function index()
    {
        // Mengambil reservasi beserta relasi pelanggan dan meja.
        $reservations = Reservation::with(['user', 'restaurantTable'])
            ->latest()
            ->get();

        // Mengirim data reservasi ke halaman pengelolaan admin.
        return view('admin.reservations.index', compact('reservations'));
    }

    /*
    |--------------------------------------------------------------------------
    | Reservation Calendar
    |--------------------------------------------------------------------------
    | Menampilkan halaman kalender reservasi administrator.
    */

    public function calendar()
    {
        // Memanggil halaman kalender reservasi.
        return view('admin.calendar');
    }

    /*
    |--------------------------------------------------------------------------
    | Calendar Events
    |--------------------------------------------------------------------------
    | Mengambil data reservasi dan mengubahnya menjadi format
    | yang dapat dibaca oleh library FullCalendar.
    */

    public function calendarEvents()
    {
        // Mengambil data reservasi beserta informasi pelanggan dan meja.
        // Data difilter berdasarkan status reservasi yang digunakan.
        $reservations = Reservation::with(['user', 'restaurantTable'])
            ->whereIn('status', [
                'pending',
                'confirmed',
                'cancelled',
                'rejected',
                'completed'
            ])
            ->get();

        // Mengubah setiap data reservasi menjadi objek event kalender.
        $events = $reservations->map(function ($reservation) {

            // Menentukan warna kalender berdasarkan status reservasi.
            $colors = [
                'pending' => '#eab308',
                'confirmed' => '#22c55e',
                'cancelled' => '#ef4444',
                'rejected' => '#991b1b',
                'completed' => '#3b82f6',
            ];

            // Membentuk data event yang akan ditampilkan FullCalendar.
            return [
                'id' => $reservation->id,

                // Menampilkan jam, nama pelanggan, dan nomor meja.
                'title' => substr($reservation->start_time, 0, 5)
                    . ' ' . $reservation->user->name
                    . ' - ' . $reservation->restaurantTable->table_number,

                // Menentukan waktu mulai dan selesai event.
                'start' => $reservation->reservation_date . 'T' . $reservation->start_time,
                'end' => $reservation->reservation_date . 'T' . $reservation->end_time,

                // Menentukan warna event sesuai status reservasi.
                'backgroundColor' => $colors[$reservation->status],
                'borderColor' => $colors[$reservation->status],

                // Menyediakan informasi tambahan untuk detail event.
                'extendedProps' => [
                    'customer' => $reservation->user->name,
                    'table' => $reservation->restaurantTable->table_number,
                    'guest_count' => $reservation->guest_count,
                    'status' => ucfirst($reservation->status),
                ],
            ];
        });

        // Mengirim data event dalam format JSON ke FullCalendar.
        return response()->json($events);
    }

    /*
    |--------------------------------------------------------------------------
    | Reservation Detail
    |--------------------------------------------------------------------------
    | Menampilkan detail reservasi beserta informasi pelanggan,
    | meja restoran, dan seluruh riwayat perubahan status.
    */

    public function show(Reservation $reservation)
    {
        // Mengambil data relasi yang diperlukan untuk halaman detail.
        $reservation->load([
            'user',
            'restaurantTable',
            'statusLogs.changedBy',
        ]);

        // Menampilkan halaman detail reservasi administrator.
        return view('admin.reservations.show', compact('reservation'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Reservation Status
    |--------------------------------------------------------------------------
    | Memproses perubahan status reservasi oleh administrator.
    | Setiap perubahan akan dicatat pada tabel reservation_status_logs.
    */

    public function updateStatus(Request $request, Reservation $reservation)
    {
        // Memvalidasi status baru dan catatan dari administrator.
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['confirmed', 'rejected', 'completed', 'cancelled']),
            ],
            'notes' => 'nullable|string|max:1000',
        ]);

        // Memastikan perubahan status mengikuti aturan sistem.
        // Reservasi yang bukan pending hanya boleh diubah menjadi
        // cancelled atau completed melalui kondisi ini.
        if (
            $reservation->status !== 'pending' &&
            !in_array($validated['status'], ['cancelled', 'completed'])
        ) {
            return back()->with('error', 'Perubahan status tidak diizinkan.');
        }

        // Menjalankan pembaruan status dan pencatatan riwayat
        // dalam satu transaksi database.
        DB::transaction(function () use ($validated, $reservation) {

            // Memperbarui status reservasi.
            $reservation->update([
                'status' => $validated['status'],
            ]);

            // Menyimpan catatan perubahan status dan admin yang melakukannya.
            ReservationStatusLog::create([
                'reservation_id' => $reservation->id,
                'changed_by' => Auth::id(),
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        // Mengarahkan admin kembali ke daftar reservasi
        // dengan pesan bahwa status berhasil diperbarui.
        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Status reservasi berhasil diperbarui.');
    }
}
