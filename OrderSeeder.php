<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            $user = User::factory()->create(['name' => 'Admin', 'email' => 'admin@example.com']);
        }

        $products = [
            ['name' => 'Kaos Polos Premium', 'price' => 85000],
            ['name' => 'Celana Jeans Slim Fit', 'price' => 250000],
            ['name' => 'Jaket Bomber', 'price' => 320000],
            ['name' => 'Kemeja Flannel', 'price' => 175000],
            ['name' => 'Hoodie Oversize', 'price' => 210000],
            ['name' => 'Sneakers Canvas', 'price' => 450000],
            ['name' => 'Topi Baseball', 'price' => 65000],
            ['name' => 'Tas Ransel', 'price' => 380000],
        ];

        // Generate 90 hari ke belakang data
        for ($day = 89; $day >= 0; $day--) {
            $date = Carbon::now()->subDays($day);
            $ordersPerDay = rand(2, 8);

            for ($i = 0; $i < $ordersPerDay; $i++) {
                $product = $products[array_rand($products)];
                $qty = rand(1, 3);
                $total = $product['price'] * $qty;

                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'user_id'      => $user->id,
                    'total_amount' => $total,
                    'status'       => collect(['pending', 'processing', 'completed', 'completed', 'completed'])->random(),
                    'payment_method' => collect(['transfer', 'cod', 'ewallet'])->random(),
                    'created_at'   => $date->copy()->addHours(rand(8, 20))->addMinutes(rand(0, 59)),
                    'updated_at'   => $date->copy()->addHours(rand(8, 20))->addMinutes(rand(0, 59)),
                ]);

                $order->items()->create([
                    'product_name' => $product['name'],
                    'quantity'     => $qty,
                    'price'        => $product['price'],
                ]);
            }
        }
    }
}