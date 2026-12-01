<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name' => 'Administrator Portofolio',
                'password' => Hash::make('password123'),
            ]
        );

        $this->call([
            PortfolioSeeder::class,
        ]);
    }
}

