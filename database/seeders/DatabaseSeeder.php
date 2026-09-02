<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Admin',
                'phone_number' => '0000000000',
                'location' => 'Head Office',
                'role' => 'admin',
                'wallet' => 10000,
                'image' => 'images/defaults/default_user_img.jpg',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
            ]
        );

        $owner = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Shop Owner',
                'phone_number' => '1234567890',
                'location' => 'Nairobi',
                'role' => 'user',
                'wallet' => 25000,
                'image' => 'images/defaults/default_user_img.jpg',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
            ]
        );

        $shop = Shop::firstOrCreate(
            ['name' => 'Urban Cart'],
            [
                'address' => '123 Market Street, Nairobi',
                'owner_id' => $owner->id,
            ]
        );

        $products = [
            [
                'name' => 'Classic Tee',
                'category' => 'Fashion',
                'description' => 'Cotton premium t-shirt',
                'price' => 1200,
                'quantity' => 25,
            ],
            [
                'name' => 'Wireless Earbuds',
                'category' => 'Electronics',
                'description' => 'Noise-canceling bluetooth earbuds',
                'price' => 4500,
                'quantity' => 18,
            ],
            [
                'name' => 'Coffee Mug',
                'category' => 'Home',
                'description' => 'Ceramic coffee mug with lid',
                'price' => 800,
                'quantity' => 40,
            ],
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                [
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'shop_id' => $shop->id,
                ],
                [
                    'category' => $productData['category'],
                    'price' => $productData['price'],
                    'image' => 'images/defaults/default_product_img.jpg',
                    'quantity' => $productData['quantity'],
                ]
            );
        }
    }
}
