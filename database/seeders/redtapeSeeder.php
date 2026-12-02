<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class redtapeSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('Admin@123'),
                

            ],

            [
                'name' => 'amit',
                'email' => 'amit@gmail.com',
                'password' => Hash::make('Amit@123'),

            ],

        ]);
    }
}
