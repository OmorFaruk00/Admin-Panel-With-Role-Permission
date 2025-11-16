<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [

            [
                'name' => "Admin",
                'email' => 'admin@gmail.com',
                'phone' => '017800000000',
                'password' =>  Hash::make('Admin@2025'),
            ],
            [
                'name' => "User",
                'email' => 'user@gmail.com',
                'phone' => '017800000000',
                'password' =>  Hash::make('User@2025'),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
