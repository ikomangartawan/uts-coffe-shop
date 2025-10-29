<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $productsByCategory = [
            'Coffee' => [
                ['name' => 'Espresso', 'price' => 20000],
                ['name' => 'Cappuccino', 'price' => 25000],
                ['name' => 'Americano', 'price' => 23000],
                ['name' => 'Latte', 'price' => 26000],
                ['name' => 'Mocha', 'price' => 28000],
            ],
            'Non-Coffee' => [
                ['name' => 'Chocolate Milk', 'price' => 22000],
                ['name' => 'Matcha Latte', 'price' => 27000],
                ['name' => 'Red Velvet Latte', 'price' => 27000],
            ],
            'Tea & Latte' => [
                ['name' => 'Lemon Tea', 'price' => 18000],
                ['name' => 'Green Tea Latte', 'price' => 25000],
                ['name' => 'Thai Tea', 'price' => 23000],
            ],
            'Desserts' => [
                ['name' => 'Cheesecake', 'price' => 30000],
                ['name' => 'Brownies', 'price' => 25000],
                ['name' => 'Croissant', 'price' => 22000],
            ],
            'Snacks' => [
                ['name' => 'French Fries', 'price' => 20000],
                ['name' => 'Onion Rings', 'price' => 18000],
                ['name' => 'Chicken Wings', 'price' => 35000],
            ],
            'Cold Brew' => [
                ['name' => 'Classic Cold Brew', 'price' => 28000],
                ['name' => 'Vanilla Cold Brew', 'price' => 30000],
            ],
            'Frappuccino' => [
                ['name' => 'Caramel Frappe', 'price' => 32000],
                ['name' => 'Mocha Frappe', 'price' => 33000],
            ],
            'Pastries' => [
                ['name' => 'Butter Croissant', 'price' => 20000],
                ['name' => 'Chocolate Danish', 'price' => 23000],
            ],
            'Signature Drinks' => [
                ['name' => 'Coffee Caramel Blend', 'price' => 35000],
                ['name' => 'Iced Honey Latte', 'price' => 33000],
            ],
            'Seasonal Specials' => [
                ['name' => 'Pumpkin Spice Latte', 'price' => 37000],
                ['name' => 'Peppermint Mocha', 'price' => 36000],
            ],
        ];

        foreach ($productsByCategory as $categoryName => $products) {
            $category = Category::where('name', $categoryName)->first();

            if ($category) {
                foreach ($products as $item) {
                    Product::create([
                        'name' => $item['name'],
                        'category_id' => $category->id,
                        'description' => "Menu populer di kategori {$category->name}.",
                        'price' => $item['price'],
                        'stock' => rand(10, 50),
                    ]);
                }
            }
        }
    }
}
