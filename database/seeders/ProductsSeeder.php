<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [//1
                'name' => 'Giày bóng đá Nike Mercurial Superfly 9',
                'slug' => Str::slug('Giày bóng đá Nike Mercurial Superfly 9'),
                'description' => 'Giày đá bóng cao cấp cho sân cỏ nhân tạo, ôm chân và nhẹ.',
                'images' => 'nike_superfly9.jpg',
                'price' => 2590000,
                'quantity' => 15,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//2
                'name' => 'Giày bóng đá Adidas Predator Accuracy',
                'slug' => Str::slug('Giày bóng đá Adidas Predator Accuracy'),
                'description' => 'Mẫu giày nổi tiếng với độ chính xác cao khi sút bóng.',
                'images' => 'adidas_predator.jpg',
                'price' => 2790000,
                'quantity' => 10,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//3
                'name' => 'Áo bóng rổ Jordan Jumpman',
                'slug' => Str::slug('Áo bóng rổ Jordan Jumpman'),
                'description' => 'Áo thể thao chuyên dụng cho người chơi bóng rổ chuyên nghiệp.',
                'images' => 'jordan_jumpman.jpg',
                'price' => 990000,
                'quantity' => 25,
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//4
                'name' => 'Bóng rổ Spalding NBA Grip Control',
                'slug' => Str::slug('Bóng rổ Spalding NBA Grip Control'),
                'description' => 'Bóng đạt tiêu chuẩn NBA, cầm nắm tốt, độ bền cao.',
                'images' => 'spalding_nba.jpg',
                'price' => 1290000,
                'quantity' => 20,
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//5
                'name' => 'Vợt cầu lông Yonex Astrox 100ZZ',
                'slug' => Str::slug('Vợt cầu lông Yonex Astrox 100ZZ'),
                'description' => 'Vợt cao cấp cho vận động viên, kiểm soát và tấn công tốt.',
                'images' => 'yonex_astrox_100zz.jpg',
                'price' => 3690000,
                'quantity' => 12,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//6
                'name' => 'Găng tay thủ môn Puma Ultra Grip 1',
                'slug' => Str::slug('Găng tay thủ môn Puma Ultra Grip 1'),
                'description' => 'Găng tay chuyên dụng cho thủ môn, độ bám cao, thoáng khí.',
                'images' => 'puma_gloves.jpg',
                'price' => 850000,
                'quantity' => 30,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//7
                'name' => 'Nón thể thao Under Armour',
                'slug' => Str::slug('Nón thể thao Under Armour'),
                'description' => 'Nón thể thao cao cấp, thấm hút mồ hôi, chống nắng tốt.',
                'images' => 'ua_cap.jpg',
                'price' => 450000,
                'quantity' => 40,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//8
                'name' => 'Vớ thể thao Nike Everyday Plus',
                'slug' => Str::slug('Vớ thể thao Nike Everyday Plus'),
                'description' => 'Vớ dày, êm, co giãn, giúp vận động thoải mái cả ngày.',
                'images' => 'nike_socks.jpg',
                'price' => 190000,
                'quantity' => 60,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//9
                'name' => 'Áo khoác thể thao Adidas Climacool',
                'slug' => Str::slug('Áo khoác thể thao Adidas Climacool'),
                'description' => 'Áo khoác nhẹ, thoáng khí, phù hợp tập luyện và di chuyển.',
                'images' => 'adidas_climacool.jpg',
                'price' => 1290000,
                'quantity' => 18,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//10
                'name' => 'Túi thể thao Nike Brasilia Duffel',
                'slug' => Str::slug('Túi thể thao Nike Brasilia Duffel'),
                'description' => 'Túi xách đựng đồ tập, rộng rãi, có ngăn chống nước.',
                'images' => 'nike_duffel.jpg',
                'price' => 890000,
                'quantity' => 15,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
