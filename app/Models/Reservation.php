<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/*
|--------------------------------------------------------------------------
| Reservation Model
|--------------------------------------------------------------------------
| Model ini merepresentasikan tabel reservations pada database.
| Digunakan untuk mengelola data pemesanan meja restoran.
*/

class Reservation extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    | $fillable menentukan kolom yang boleh diisi secara mass assignment.
    | Dengan demikian, hanya kolom yang terdaftar di bawah ini
    | yang dapat diisi melalui proses seperti Reservation::create().
    */

    protected $fillable = [
        'user_id',             // ID pengguna yang membuat reservasi.
        'table_id',             // ID meja restoran yang dipesan.
        'reservation_date',    // Tanggal pelaksanaan reservasi.
        'start_time',          // Waktu mulai reservasi.
        'end_time',            // Waktu selesai reservasi.
        'duration_minutes',    // Durasi reservasi dalam satuan menit.
        'guest_count',         // Jumlah tamu yang akan datang.
        'status',              // Status reservasi.
        'notes',               // Catatan tambahan dari pelanggan.
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi dengan Tabel Users
    |--------------------------------------------------------------------------
    | belongsTo menunjukkan bahwa setiap reservasi
    | dimiliki oleh satu pengguna.
    | Relasi ini menggunakan foreign key user_id.
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi dengan Tabel Restaurant Tables
    |--------------------------------------------------------------------------
    | Setiap reservasi menggunakan satu meja restoran.
    | Foreign key yang digunakan adalah table_id.
    */

    public function restaurantTable()
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi dengan Tabel Reservation Status Logs
    |--------------------------------------------------------------------------
    | Satu reservasi dapat memiliki banyak catatan perubahan status.
    | Relasi ini digunakan untuk menyimpan riwayat perubahan
    | status reservasi, misalnya pending, confirmed, atau cancelled.
    */

    public function statusLogs()
    {
        return $this->hasMany(ReservationStatusLog::class);
    }
}
