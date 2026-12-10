<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pos.local'],
            ['name' => 'Admin', 'password' => env('ADMIN_PASSWORD'), 'role' => 'admin']
        );

        $products = [
            ['Iced Americano', 'Drinks', 2.00, 45],
            ['Matcha Latte', 'Drinks', 2.75, 30],
            ['Croissant', 'Bakery', 2.25, 18],
            ['Chicken Sandwich', 'Food', 3.50, 12],
            ['Mineral Water', 'Drinks', 0.75, 4],
            ['Chocolate Muffin', 'Bakery', 1.80, 22],
        ];

        foreach ($products as [$name, $category, $price, $stock]) {
            Product::firstOrCreate(
                ['name' => $name],
                ['category' => $category, 'price' => $price, 'stock' => $stock]
            );
        }
    }
}