<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // // Create admin user
        // User::create([
        //     'first_name' => "Cardo",
        //     'last_name' => "Dalisay",
        //     'gender' => "Male",
        //     'phone' => "09123456789",
        //     'address' => "Butuan city",
        //     'email' => "admin@gmail.com",
        //     'password' => Hash::make('password'),
        //     'avatar' => 'girl-1.png',
        //     'about' => "hello from the other world",
        //     'role' => 'admin',
        //     'status' => true,
        //     'remember_token' => Str::random(10),
        //     'created_at' => Carbon::now()
        // ]);

        // // Create first regular user
        // User::create([
        //     'first_name' => "John",
        //     'last_name' => "Doe",
        //     'gender' => "Male",
        //     'phone' => "0987654321",
        //     'address' => "Manila City",
        //     'email' => "user1@gmail.com",
        //     'password' => Hash::make('password'),
        //     'avatar' => 'default.png',
        //     'about' => "Regular user account 1",
        //     'role' => 'user',
        //     'status' => true,
        //     'remember_token' => Str::random(10),
        //     'created_at' => Carbon::now()
        // ]);

        // // Create second regular user
        // User::create([
        //     'first_name' => "Jane",
        //     'last_name' => "Smith",
        //     'gender' => "Female",
        //     'phone' => "0912345678",
        //     'address' => "Cebu City",
        //     'email' => "user2@gmail.com",
        //     'password' => Hash::make('password'),
        //     'avatar' => 'default.png',
        //     'about' => "Regular user account 2",
        //     'role' => 'user',
        //     'status' => true,
        //     'remember_token' => Str::random(10),
        //     'created_at' => Carbon::now()
        // ]);

        // Create 10 random users
        // User::factory()->count(10)->create();
    }
} 