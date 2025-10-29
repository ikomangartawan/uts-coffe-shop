<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Coffee', 'description' => 'Berbagai jenis kopi panas dan dingin'],
            ['name' => 'Non-Coffee', 'description' => 'Minuman selain kopi seperti teh dan cokelat'],
            ['name' => 'Tea & Latte', 'description' => 'Minuman teh dan latte spesial'],
            ['name' => 'Desserts', 'description' => 'Kue dan makanan manis pendamping kopi'],
            ['name' => 'Snacks', 'description' => 'Camilan ringan teman nongkrong'],
            ['name' => 'Cold Brew', 'description' => 'Kopi seduh dingin menyegarkan'],
            ['name' => 'Frappuccino', 'description' => 'Minuman dingin dengan whipped cream'],
            ['name' => 'Pastries', 'description' => 'Roti dan croissant khas coffee shop'],
            ['name' => 'Signature Drinks', 'description' => 'Menu khas coffee shop favorit'],
            ['name' => 'Seasonal Specials', 'description' => 'Menu musiman unik dan terbatas'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
