<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Create Reservation Status Logs Table
|--------------------------------------------------------------------------
| Migration ini membuat tabel reservation_status_logs untuk
| mencatat riwayat perubahan status reservasi.
| Data mencakup reservasi terkait, pengguna yang melakukan perubahan,
| status yang dicatat, dan catatan tambahan.
*/

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | Run Migrations
    |--------------------------------------------------------------------------
    | Membuat tabel reservation_status_logs beserta relasinya.
    */

    public function up(): void
    {
        Schema::create('reservation_status_logs', function (Blueprint $table) {

            // Membuat primary key untuk setiap catatan riwayat.
            $table->id();

            /*
             * Menghubungkan riwayat dengan data reservasi.
             * Jika reservasi dihapus, seluruh riwayat statusnya
             * juga akan dihapus secara otomatis.
             */
            $table->foreignId('reservation_id')
                  ->constrained('reservations')
                  ->cascadeOnDelete();

            /*
             * Menghubungkan riwayat dengan pengguna yang melakukan perubahan.
             * Kolom boleh kosong jika tidak ada pengguna yang tercatat.
             * Jika akun pengguna dihapus, nilainya menjadi NULL.
             */
            $table->foreignId('changed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Menyimpan status reservasi yang dicatat dalam riwayat.
            $table->string('status', 20);

            // Menyimpan catatan tambahan dan boleh dikosongkan.
            $table->text('notes')->nullable();

            // Membuat kolom waktu pembuatan dan pembaruan data.
            $table->timestamps();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Rollback Migrations
    |--------------------------------------------------------------------------
    | Menghapus tabel reservation_status_logs jika migration dibatalkan.
    */

    public function down(): void
    {
        Schema::dropIfExists('reservation_status_logs');
    }
};
