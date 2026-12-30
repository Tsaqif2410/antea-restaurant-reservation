<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Create Categories Table
|--------------------------------------------------------------------------
| Migration ini membuat tabel categories untuk menyimpan
| kategori menu yang digunakan dalam sistem ANTEA.
*/

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | Run Migrations
    |--------------------------------------------------------------------------
    | Membuat tabel categories beserta kolom-kolomnya.
    */

    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {

            // Membuat primary key dengan tipe unsigned big integer.
            $table->id();

            // Menyimpan nama kategori dengan panjang maksimal 100 karakter.
            $table->string('name', 100);

            // Menyimpan deskripsi kategori dan boleh dikosongkan.
            $table->text('description')->nullable();

            // Membuat kolom created_at dan updated_at secara otomatis.
            $table->timestamps();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Rollback Migrations
    |--------------------------------------------------------------------------
    | Menghapus tabel categories jika migration dibatalkan.
    */

    public function down(): void
    {
        // Menghapus tabel categories jika tabel tersebut tersedia.
        $table = Schema::dropIfExists('categories');
    }
};
