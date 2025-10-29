<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class CoffeeShopSeeder extends Seeder
{
    /**
     * Jalankan seeder utama untuk kategori & produk.
     */
    public function run(): void
    {
        // Daftar kategori umum di coffee shop
        $categories = [
            ['name' => 'Coffee', 'description' => 'Berbagai jenis kopi panas dan dingin'],
            ['name' => 'Non-Coffee', 'description' => 'Minuman selain kopi seperti teh dan cokelat'],
            ['name' => 'Tea & Latte', 'description' => 'Minuman teh dan latte spesial'],
            ['name' => 'Desserts', 'description' => 'Kue dan makanan manis pendamping kopi'],
            ['name' => 'Snacks', 'description' => 'Camilan ringan teman nongkrong'],
        ];

        foreach ($categories as $data) {
            Category::firstOrCreate(['name' => $data['name']], $data);
        }

        // Daftar produk populer sesuai kategori
        $products = [
            'Coffee' => [
                ['Espresso', 20000],
                ['Cappuccino', 25000],
                ['Caffè Latte', 25000],
                ['Americano', 18000],
                ['Mocha', 27000],
                ['Caramel Macchiato', 30000],
                ['Flat White', 26000],
            ],
            'Non-Coffee' => [
                ['Iced Chocolate', 24000],
                ['Matcha Latte', 27000],
                ['Red Velvet Latte', 27000],
                ['Cheese Tea', 23000],
            ],
            'Tea & Latte' => [
                ['Iced Lemon Tea', 20000],
                ['Green Tea Latte', 26000],
                ['Earl Grey Tea', 22000],
            ],
            'Desserts' => [
                ['Cheesecake', 35000],
                ['Tiramisu', 38000],
                ['Brownies', 25000],
                ['Pudding Caramel', 22000],
            ],
            'Snacks' => [
                ['Croissant', 18000],
                ['Donut', 15000],
                ['French Fries', 20000],
                ['Garlic Bread', 22000],
            ],
        ];

        foreach ($products as $categoryName => $items) {
            $category = Category::where('name', $categoryName)->first();

            foreach ($items as [$name, $price]) {
                Product::firstOrCreate(
                    ['name' => $name],
                    [
                        'category_id' => $category->id,
                        'description' => "Menu populer di kategori {$categoryName}.",
                        'price' => $price,
                        'stock' => rand(10, 100),
                    ]
                );
            }
        }

        $this->command->info('✅ Coffee shop data berhasil diisi (kategori + produk)!');
    }
}
