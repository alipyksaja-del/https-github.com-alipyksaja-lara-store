<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Admin', 'email' => 'admin@shopalip.test', 'role' => 'admin'],
            ['name' => 'Kasir', 'email' => 'kasir@shopalip.test', 'role' => 'kasir'],
            ['name' => 'User', 'email' => 'user@shopalip.test', 'role' => 'user'],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => Hash::make('password'),
                ],
            );
        }

        $products = [
            [
                'name' => 'Kopi Susu Alip',
                'description' => 'Kopi susu gula aren botolan untuk teman kerja dan santai.',
                'price' => 18000,
                'stock' => 40,
                'image_path' => 'images/products/kopi-susu.svg',
            ],
            [
                'name' => 'Roti Coklat Premium',
                'description' => 'Roti lembut dengan isian coklat pekat dan taburan meses.',
                'price' => 12000,
                'stock' => 55,
                'image_path' => 'images/products/roti-coklat.svg',
            ],
            [
                'name' => 'Paket Snack Hemat',
                'description' => 'Paket camilan pilihan untuk keluarga dan acara kecil.',
                'price' => 35000,
                'stock' => 25,
                'image_path' => 'images/products/snack-hemat.svg',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product,
            );
        }
    }
}
