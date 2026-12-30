<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/*
|--------------------------------------------------------------------------
| RestaurantTable Model
|--------------------------------------------------------------------------
| Model ini merepresentasikan tabel restaurant_tables pada database.
| Digunakan untuk mengelola informasi meja restoran,
| seperti nomor meja, kapasitas, dan status meja.
*/

class RestaurantTable extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    | $fillable menentukan kolom yang diperbolehkan untuk diisi
    | melalui proses mass assignment.
    */

    protected $fillable = [
        'table_number', // Nomor identitas meja restoran.
        'capacity',     // Kapasitas maksimal tamu pada meja.
        'status',       // Status meja, misalnya active atau inactive.
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi dengan Tabel Reservations
    |--------------------------------------------------------------------------
    | Satu meja restoran dapat memiliki banyak data reservasi
    | pada waktu yang berbeda.
    | Foreign key yang digunakan adalah table_id pada tabel reservations.
    */

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'table_id');
    }
}
