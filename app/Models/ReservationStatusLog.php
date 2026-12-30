<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/*
|--------------------------------------------------------------------------
| ReservationStatusLog Model
|--------------------------------------------------------------------------
| Model ini merepresentasikan tabel reservation_status_logs.
| Digunakan untuk menyimpan riwayat perubahan status reservasi,
| termasuk pengguna yang melakukan perubahan dan catatan tambahan.
*/

class ReservationStatusLog extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    | Menentukan kolom yang boleh diisi melalui mass assignment.
    */

    protected $fillable = [
        'reservation_id', // ID reservasi yang statusnya mengalami perubahan.
        'changed_by',     // ID pengguna yang melakukan perubahan status.
        'status',         // Status reservasi yang dicatat.
        'notes',          // Catatan tambahan mengenai perubahan status.
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi dengan Tabel Reservations
    |--------------------------------------------------------------------------
    | Setiap catatan riwayat status dimiliki oleh satu reservasi.
    | Foreign key yang digunakan adalah reservation_id.
    */

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi dengan Tabel Users
    |--------------------------------------------------------------------------
    | Setiap catatan perubahan status dapat dikaitkan
    | dengan satu pengguna yang melakukan perubahan.
    | Foreign key yang digunakan adalah changed_by.
    */

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
