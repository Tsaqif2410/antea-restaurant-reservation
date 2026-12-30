<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    // Membuat kategori menu awal ANTEA.
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Appetizer',
                'description' => 'Menu pembuka sebelum hidangan utama.',
            ],
            [
                'name' => 'Main Course',
                'description' => 'Hidangan utama restoran.',
            ],
            [
                'name' => 'Dessert',
                'description' => 'Hidangan penutup.',
            ],
            [
                'name' => 'Beverages',
                'description' => 'Aneka minuman.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}