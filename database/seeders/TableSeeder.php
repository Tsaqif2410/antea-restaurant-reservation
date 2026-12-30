<?php

namespace Database\Seeders;

use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    // Membuat data meja restoran ANTEA.
    public function run(): void
    {
        $tables = [
            ['table_number' => 'T01', 'capacity' => 2],
            ['table_number' => 'T02', 'capacity' => 2],
            ['table_number' => 'T03', 'capacity' => 2],
            ['table_number' => 'T04', 'capacity' => 4],
            ['table_number' => 'T05', 'capacity' => 4],
            ['table_number' => 'T06', 'capacity' => 4],
            ['table_number' => 'T07', 'capacity' => 6],
            ['table_number' => 'T08', 'capacity' => 6],
        ];

        foreach ($tables as $table) {
            RestaurantTable::updateOrCreate(
                ['table_number' => $table['table_number']],
                [
                    'capacity' => $table['capacity'],
                    'status' => 'active',
                ]
            );
        }
    }
}