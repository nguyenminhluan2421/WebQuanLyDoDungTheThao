<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CustomersSeeder extends Seeder
{
    public function run()
    {
        // Xóa dữ liệu cũ (nếu cần)
        DB::table('customers')->truncate();

        // Giả sử trong bảng users đã có 3 user có id là 1, 2, 3
        $customers = [
            [
                'acc_id' => 1,
                'fullname' => 'Nguyễn Văn A',
                'address' => '123 Lê Lợi, Hà Nội',
                'phone_number' => '0905123456',
                'dob' => '1998-05-15',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'acc_id' => 2,
                'fullname' => 'Trần Thị B',
                'address' => '45 Nguyễn Huệ, Đà Nẵng',
                'phone_number' => '0987654321',
                'dob' => '2000-09-21',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'acc_id' => 3,
                'fullname' => 'Lê Văn C',
                'address' => '78 Hai Bà Trưng, TP.HCM',
                'phone_number' => '0912345678',
                'dob' => '1995-12-05',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('customers')->insert($customers);
    }
}
