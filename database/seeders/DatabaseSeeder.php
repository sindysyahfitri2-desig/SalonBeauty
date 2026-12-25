<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'name' => 'Dini',
            'email' => 'Salon@gmail.com',
            'password' => 'salonmanipadi123,',
            'role' => 'admin',
        ]);
    }
}