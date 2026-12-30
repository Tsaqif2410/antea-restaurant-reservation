<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    // Membuat data menu awal ANTEA.
    public function run(): void
    {
        $menus = [
            [
                'category' => 'Appetizer',
                'name' => 'Garlic Bread',
                'description' => 'Roti panggang dengan mentega dan bawang putih.',
                'price' => 25000,
            ],
            [
                'category' => 'Appetizer',
                'name' => 'Chicken Wings',
                'description' => 'Sayap ayam dengan saus spesial ANTEA.',
                'price' => 35000,
            ],
            [
                'category' => 'Main Course',
                'name' => 'Grilled Chicken',
                'description' => 'Ayam panggang dengan saus dan sayuran.',
                'price' => 55000,
            ],
            [
                'category' => 'Main Course',
                'name' => 'Beef Steak',
                'description' => 'Daging sapi panggang dengan saus pilihan.',
                'price' => 85000,
            ],
            [
                'category' => 'Main Course',
                'name' => 'Creamy Pasta',
                'description' => 'Pasta dengan saus krim yang lembut.',
                'price' => 45000,
            ],
            [
                'category' => 'Dessert',
                'name' => 'Chocolate Lava Cake',
                'description' => 'Kue cokelat dengan lelehan cokelat di dalamnya.',
                'price' => 30000,
            ],
            [
                'category' => 'Beverages',
                'name' => 'Iced Lemon Tea',
                'description' => 'Teh lemon segar dengan es.',
                'price' => 18000,
            ],
            [
                'category' => 'Beverages',
                'name' => 'Iced Coffee Latte',
                'description' => 'Kopi espresso dengan susu dan es.',
                'price' => 28000,
            ],
        ];

        foreach ($menus as $item) {
            $category = Category::where('name', $item['category'])->firstOrFail();

            Menu::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $category->id,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'is_available' => true,
                ]
            );
        }
    }
}