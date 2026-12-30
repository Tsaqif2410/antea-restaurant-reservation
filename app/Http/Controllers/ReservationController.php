<?php

namespace App\Http\Controllers;

// Import Model yang digunakan untuk mengelola data reservasi,
// meja restoran, dan riwayat perubahan status.
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\ReservationStatusLog;

// Import class dan fasilitas Laravel.
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/*
|--------------------------------------------------------------------------
| Reservation Controller
|--------------------------------------------------------------------------
| Controller ini menangani proses reservasi dari sisi pelanggan,
| mulai dari menampilkan formulir, menyimpan reservasi,
| melihat riwayat, menampilkan tiket, hingga membatalkan reservasi.
*/

class ReservationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Create Reservation
    |--------------------------------------------------------------------------
    | Menampilkan formulir reservasi dan mengambil daftar meja
    | yang masih memiliki status aktif.
    */

    public function create()
    {
        // Mengambil meja aktif dan mengurutkannya berdasarkan nomor meja.
        $tables = RestaurantTable::where('status', 'active')
            ->orderBy('table_number')
            ->get();

        // Mengirim data meja ke halaman formulir reservasi.
        return view('reservations.create', compact('tables'));
    }

    /*
    |--------------------------------------------------------------------------
    | Store Reservation
    |--------------------------------------------------------------------------
    | Memvalidasi dan menyimpan reservasi baru.
    | Proses ini juga memeriksa kapasitas meja dan mencegah
    | bentrok jadwal dengan reservasi lain.
    */

    public function store(Request $request)
    {
        // Memvalidasi seluruh input yang dikirim pelanggan.
        $validated = $request->validate([
            'table_id' => 'required|exists:restaurant_tables,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'guest_count' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Mengambil data meja berdasarkan ID yang dipilih pelanggan.
        $table = RestaurantTable::findOrFail($validated['table_id']);

        // Memastikan meja aktif dan kapasitasnya mencukupi jumlah tamu.
        if ($table->status !== 'active' || $table->capacity < $validated['guest_count']) {
            throw ValidationException::withMessages([
                'table_id' => 'Meja tidak tersedia atau kapasitas tidak mencukupi.',
            ]);
        }

        // Menentukan waktu mulai reservasi.
        $startTime = $validated['start_time'];

        // Menghitung waktu selesai dengan durasi reservasi 120 menit.
        $endTime = date('H:i', strtotime($startTime . ' +120 minutes'));

        /*
         * Menjalankan proses penyimpanan dalam database transaction.
         * lockForUpdate() mengunci data meja selama transaksi berlangsung
         * untuk membantu mencegah pemesanan bersamaan pada meja yang sama.
         */

        $reservation = DB::transaction(function () use (
            $validated,
            $startTime,
            $endTime,
            $table
        ) {
            // Mengunci data meja yang dipilih selama transaksi.
            $lockedTable = RestaurantTable::whereKey($table->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa apakah terdapat reservasi lain yang waktunya bertabrakan.
            // Hanya reservasi berstatus pending dan confirmed yang diperhitungkan.
            $isUnavailable = Reservation::where('table_id', $lockedTable->id)
                ->where('reservation_date', $validated['reservation_date'])
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->exists();

            // Jika ditemukan jadwal yang bertabrakan, proses dihentikan.
            if ($isUnavailable) {
                throw ValidationException::withMessages([
                    'start_time' => 'Meja sudah dipesan pada waktu tersebut.',
                ]);
            }

            // Membuat dan menyimpan data reservasi baru.
            $reservation = Reservation::create([
                'user_id' => Auth::id(),                    // ID pelanggan yang login.
                'table_id' => $lockedTable->id,             // ID meja yang dipilih.
                'reservation_date' => $validated['reservation_date'], // Tanggal reservasi.
                'start_time' => $startTime,                 // Waktu mulai.
                'end_time' => $endTime,                     // Waktu selesai.
                'duration_minutes' => 120,                  // Durasi reservasi.
                'guest_count' => $validated['guest_count'], // Jumlah tamu.
                'status' => 'pending',                      // Status awal reservasi.
                'notes' => $validated['notes'] ?? null,     // Catatan tambahan.
            ]);

            // Mencatat status awal reservasi ke tabel riwayat status.
            ReservationStatusLog::create([
                'reservation_id' => $reservation->id,
                'changed_by' => Auth::id(),
                'status' => 'pending',
                'notes' => 'Reservasi dibuat oleh pelanggan.',
            ]);

            // Mengembalikan data reservasi yang berhasil dibuat.
            return $reservation;
        });

        // Mengarahkan pelanggan ke halaman riwayat reservasi
        // dan menampilkan pesan keberhasilan.
        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reservasi berhasil dikirim.');
    }

    /*
    |--------------------------------------------------------------------------
    | Reservation History
    |--------------------------------------------------------------------------
    | Mengambil dan menampilkan seluruh riwayat reservasi
    | milik pelanggan yang sedang login.
    */

    public function index()
    {
        // Mengambil data reservasi beserta informasi meja restoran.
        $reservations = Reservation::with('restaurantTable')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        // Mengirim data reservasi ke halaman riwayat pelanggan.
        return view('reservations.index', compact('reservations'));
    }

    /*
    |--------------------------------------------------------------------------
    | Reservation Ticket
    |--------------------------------------------------------------------------
    | Menampilkan tiket reservasi sebagai bukti pemesanan.
    */

    public function ticket(Reservation $reservation)
    {
        // Memastikan pelanggan hanya dapat melihat tiket miliknya.
        abort_unless($reservation->user_id === Auth::id(), 403);

        // Mengambil data pelanggan dan meja reservasi melalui relasi Model.
        $reservation->load([
            'user',
            'restaurantTable',
        ]);

        // Menampilkan halaman tiket dengan membawa data reservasi.
        return view('reservations.ticket', compact('reservation'));
    }

    /*
    |--------------------------------------------------------------------------
    | Cancel Reservation
    |--------------------------------------------------------------------------
    | Menangani pembatalan reservasi oleh pelanggan.
    | Pembatalan hanya diperbolehkan untuk status pending dan confirmed.
    */

    public function cancel(Reservation $reservation)
    {
        // Memastikan pelanggan hanya dapat membatalkan reservasi miliknya.
        abort_unless($reservation->user_id === Auth::id(), 403);

        // Memeriksa apakah status reservasi masih dapat dibatalkan.
        if (!in_array($reservation->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Reservasi tidak dapat dibatalkan.');
        }

        // Memperbarui status dan mencatat riwayat pembatalan
        // dalam satu transaksi database.
        DB::transaction(function () use ($reservation) {

            // Mengubah status reservasi menjadi cancelled.
            $reservation->update(['status' => 'cancelled']);

            // Menyimpan riwayat pembatalan reservasi.
            ReservationStatusLog::create([
                'reservation_id' => $reservation->id,
                'changed_by' => Auth::id(),
                'status' => 'cancelled',
                'notes' => 'Reservasi dibatalkan oleh pelanggan.',
            ]);
        });

        // Kembali ke halaman sebelumnya dengan pesan keberhasilan.
        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
