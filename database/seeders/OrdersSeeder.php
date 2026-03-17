<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrdersSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('orders')->insert([
            [
                'customers_id' => 1,
                'total_price' => 6170000.00,
                'status' => 'pending',
                'shipping_address' => '123 Nguyễn Trãi, Hà Nội',
                'note' => 'Giao buổi sáng trước 10h',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customers_id' => 2,
                'total_price' => 13860000.00,
                'status' => 'confirmed',
                'shipping_address' => '45 Lê Lợi, TP. Hồ Chí Minh',
                'note' => 'Đã xác nhận thanh toán qua Momo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customers_id' => 3,
                'total_price' => 2580000.00,
                'status' => 'shipping',
                'shipping_address' => '89 Trần Hưng Đạo, Đà Nẵng',
                'note' => 'Liên hệ khách trước khi giao',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
