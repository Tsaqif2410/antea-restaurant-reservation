<?php

namespace App\Models;

// Import class yang diperlukan oleh Model User.
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/*
|--------------------------------------------------------------------------
| User Model
|--------------------------------------------------------------------------
| Model ini merepresentasikan tabel users pada database.
| Digunakan untuk mengelola data akun pelanggan dan administrator,
| termasuk proses autentikasi dan hubungan dengan data reservasi.
*/

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    // Mengaktifkan factory dan fitur notifikasi Laravel.
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    | Mengatur format atribut tertentu ketika data dibaca atau disimpan.
    */

    protected function casts(): array
    {
        return [
            // Mengubah email_verified_at menjadi objek tanggal dan waktu.
            'email_verified_at' => 'datetime',

            // Memastikan password diproses menggunakan hashing.
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi dengan Tabel Reservations
    |--------------------------------------------------------------------------
    | Satu pengguna dapat memiliki banyak data reservasi.
    | Relasi ini menggunakan user_id pada tabel reservations.
    */

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
