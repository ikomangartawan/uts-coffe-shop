<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Product;
use Faker\Factory as Faker;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // daftar nama pesanan ☕
        $names = [
            'Made Suardana', 'Komang Ayu', 'Ketut Wirawan', 'Wayan Putra', 'Putu Lestari',
            'Nyoman Adi', 'Kadek Sari', 'Gede Artawan', 'Desak Ayu', 'Ngurah Aditya',
            'Ayu Wulandari', 'Komang Rai', 'Made Juniartha', 'Putu Citra', 'Nyoman Dewi',
            'Kadek Arta', 'Gede Pratama', 'Desak Putri', 'Wayan Bagus', 'Ketut Arini',
            'Ngurah Agung', 'Komang Sukma', 'Made Dian', 'Putu Anggara', 'Nyoman Sinta',
            'Kadek Wirata', 'Gede Satria', 'Desak Rani', 'Wayan Citra', 'Ketut Eri',
            'Ngurah Pande', 'Komang Indra', 'Made Ayu', 'Putu Raka', 'Nyoman Eka', 
            'Kadek Yuda', 'Gede Darma'
        ];

        $products = Product::all();

        if ($products->count() === 0) {
            $this->command->warn('⚠️ Tidak ada produk di database. Jalankan ProductSeeder dulu.');
            return;
        }

        foreach (range(1, 37) as $i) {
            // Buat order baru dulu
            $order = Order::create([
                'customer_name' => $faker->randomElement($names),
                'status'        => $faker->randomElement(['pending', 'completed', 'cancelled']),
                'total_price'   => 0,
            ]);

            // Pilih 1-3 produk acak
            $selectedProducts = $products->random(rand(1, 3));

            $total = 0;

            foreach ($selectedProducts as $product) {
                $qty = rand(1, 3);
                $subtotal = $product->price * $qty;
                $total += $subtotal;

                // Hubungkan produk ke pesanan via pivot
                $order->products()->attach($product->id, [
                    'quantity' => $qty,
                    'price'    => $product->price,
                ]);
            }

            // Update total harga
            $order->update(['total_price' => $total]);
        }

        $this->command->info('✅ 37 data pesanan berhasil ditambahkan!');
    }
}
