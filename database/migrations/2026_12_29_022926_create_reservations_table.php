<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Create Reservations Table
|--------------------------------------------------------------------------
| Migration ini membuat tabel reservations untuk menyimpan
| transaksi pemesanan meja restoran oleh pelanggan.
| Data mencakup identitas pemesan, meja, tanggal, waktu,
| durasi, jumlah tamu, status, dan catatan reservasi.
*/

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | Run Migrations
    |--------------------------------------------------------------------------
    | Membuat tabel reservations beserta kolom dan relasinya.
    */

    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {

            // Membuat primary key untuk setiap reservasi.
            $table->id();

            /*
             * Menghubungkan reservasi dengan akun pengguna.
             * Jika akun pengguna dihapus, data reservasinya
             * juga akan dihapus secara otomatis.
             */
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            /*
             * Menghubungkan reservasi dengan meja restoran.
             * restrictOnDelete() mencegah penghapusan meja
             * jika masih terdapat reservasi yang menggunakannya.
             */
            $table->foreignId('table_id')
                ->constrained('restaurant_tables')
                ->restrictOnDelete();

            // Menyimpan tanggal pelaksanaan reservasi.
            $table->date('reservation_date');

            // Menyimpan waktu mulai reservasi.
            $table->time('start_time');

            // Menyimpan waktu selesai reservasi.
            $table->time('end_time');

            // Menyimpan durasi reservasi dalam menit, default 120 menit.
            $table->unsignedInteger('duration_minutes')->default(120);

            // Menyimpan jumlah tamu yang akan datang.
            $table->unsignedInteger('guest_count');

            // Menyimpan status reservasi, default pending.
            $table->string('status', 20)->default('pending');

            // Menyimpan catatan tambahan dari pelanggan dan boleh kosong.
            $table->text('notes')->nullable();

            // Membuat kolom waktu pembuatan dan pembaruan data.
            $table->timestamps();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Rollback Migrations
    |--------------------------------------------------------------------------
    | Menghapus tabel reservations jika migration dibatalkan.
    */

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
