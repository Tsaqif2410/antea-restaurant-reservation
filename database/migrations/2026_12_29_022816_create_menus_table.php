<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Create Menus Table
|--------------------------------------------------------------------------
| Migration ini membuat tabel menus untuk menyimpan informasi
| menu restoran, termasuk kategori, nama, deskripsi,
| harga, gambar, dan status ketersediaan menu.
*/

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | Run Migrations
    |--------------------------------------------------------------------------
    | Membuat tabel menus beserta kolom dan relasinya.
    */

    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {

            // Membuat primary key untuk setiap menu.
            $table->id();

            /*
             * Membuat foreign key category_id yang menghubungkan
             * tabel menus dengan tabel categories.
             * cascadeOnDelete() menghapus menu terkait ketika
             * kategori induknya dihapus.
             */
            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            // Menyimpan nama menu restoran.
            $table->string('name');

            // Menyimpan deskripsi menu dan boleh dikosongkan.
            $table->text('description')->nullable();

            // Menyimpan harga menu dengan 12 digit dan 2 angka desimal.
            $table->decimal('price', 12, 2);

            // Menyimpan lokasi atau path gambar menu dan boleh kosong.
            $table->string('image')->nullable();

            // Menentukan ketersediaan menu, secara default bernilai true.
            $table->boolean('is_available')->default(true);

            // Membuat kolom waktu pembuatan dan pembaruan data.
            $table->timestamps();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Rollback Migrations
    |--------------------------------------------------------------------------
    | Menghapus tabel menus jika migration dibatalkan.
    */

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
