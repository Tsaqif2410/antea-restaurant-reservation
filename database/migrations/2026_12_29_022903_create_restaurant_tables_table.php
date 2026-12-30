<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Create Restaurant Tables Table
|--------------------------------------------------------------------------
| Migration ini membuat tabel restaurant_tables untuk menyimpan
| informasi meja restoran, termasuk nomor meja, kapasitas tamu,
| dan status aktif atau tidak aktif.
*/

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | Run Migrations
    |--------------------------------------------------------------------------
    | Membuat tabel restaurant_tables beserta kolom-kolomnya.
    */

    public function up(): void
    {
        Schema::create('restaurant_tables', function (Blueprint $table) {

            // Membuat primary key untuk setiap meja restoran.
            $table->id();

            // Menyimpan nomor meja dan memastikan setiap nomor unik.
            $table->string('table_number', 20)->unique();

            // Menyimpan kapasitas maksimal tamu pada setiap meja.
            $table->unsignedInteger('capacity');

            // Menyimpan status meja dengan nilai default active.
            $table->string('status', 20)->default('active');

            // Membuat kolom waktu pembuatan dan pembaruan data.
            $table->timestamps();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Rollback Migrations
    |--------------------------------------------------------------------------
    | Menghapus tabel restaurant_tables jika migration dibatalkan.
    */

    public function down(): void
    {
        Schema::dropIfExists('restaurant_tables');
    }
};
