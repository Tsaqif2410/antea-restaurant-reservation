<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun administrator.
        $this->call(AdminSeeder::class);

        // Membuat kategori menu.
        $this->call(CategorySeeder::class);

        // Membuat data menu restoran.
        $this->call(MenuSeeder::class);

        // Membuat data meja restoran.
        $this->call(TableSeeder::class);
    }
}
