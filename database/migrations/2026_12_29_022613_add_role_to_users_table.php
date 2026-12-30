<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Add Role To Users Table
|--------------------------------------------------------------------------
| Migration ini menambahkan kolom role pada tabel users.
| Kolom tersebut digunakan untuk membedakan hak akses
| antara administrator dan pelanggan.
*/

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | Run Migrations
    |--------------------------------------------------------------------------
    | Menambahkan kolom role dengan nilai default customer.
    */

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Menambahkan kolom role dengan panjang maksimal 20 karakter.
            // Jika tidak ditentukan, nilai role secara default adalah customer.
            $table->string('role', 20)->default('customer');
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Rollback Migrations
    |--------------------------------------------------------------------------
    | Menghapus kolom role apabila migration dibatalkan.
    */

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Menghapus kolom role dari tabel users.
            $table->dropColumn('role');
        });
    }
};
