<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'User Test 1',
                'email' => 'user1@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('Password1'), // Mật khẩu mã hóa
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'User Test 2',
                'email' => 'user2@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('Password2'),
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'User Test 3',
                'email' => 'user3@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('Password3'),
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
