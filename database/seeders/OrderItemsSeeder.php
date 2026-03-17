<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderItemsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('order_items')->insert([
            // Đơn hàng #1
            ['order_id' => 1, 'product_id' => 1, 'quantity' => 2, 'price' => 2000000, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 1, 'product_id' => 3, 'quantity' => 1, 'price' => 2500000,'created_at' => now(), 'updated_at' => now()],

            // Đơn hàng #2
            ['order_id' => 2, 'product_id' => 2, 'quantity' => 1, 'price' => 2150000,'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 2, 'product_id' => 5, 'quantity' => 3, 'price' => 1500000,'created_at' => now(), 'updated_at' => now()],

            // Đơn hàng #3
            ['order_id' => 3, 'product_id' => 4, 'quantity' => 2, 'price' => 2400000,'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
