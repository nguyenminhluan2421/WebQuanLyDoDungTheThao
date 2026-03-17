<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Bóng đá',
                'sport_name' => 'Football',
                'slug' => Str::slug('Bóng đá'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bóng rổ',
                'sport_name' => 'Basketball',
                'slug' => Str::slug('Bóng rổ'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cầu lông',
                'sport_name' => 'Badminton',
                'slug' => Str::slug('Cầu lông'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
