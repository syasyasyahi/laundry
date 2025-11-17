<?php

namespace Database\Seeders;

use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::insert(
            [
                'name' => 'Pimpinan',
                'email' => 'pimpinan@gmail.com',
                'password' => Hash::make('12345678'),
                'id_level' => 3
            ]
        );
    }
}
