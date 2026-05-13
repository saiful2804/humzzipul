<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Product 1: Xiaomi 17 Ultra
        Product::create([
            'name' => 'Xiaomi 17 Ultra',
            'slug' => 'xiaomi-17-ultra',
            'description' => 'Xiaomi 17 Ultra with Leica Camera. Flagship smartphone with exceptional camera system.',
            'price' => 15999000,
            'old_price' => 17999000,
            'sku' => 'XM17U-512',
            'category' => 'smartphone',
            'brand' => 'Xiaomi',
            'specifications' => json_encode([
                'chipset' => 'Snapdragon 8 Gen 4',
                'display' => '6.73" AMOLED 120Hz',
                'battery' => '5500mAh',
                'camera' => 'Leica 50MP + 48MP + 48MP'
            ]),
            'color_options' => json_encode([
                ['name' => 'Blue/Pink', 'code' => 'blue-pink', 'class' => 'bg-gradient-to-r from-blue-500 to-pink-500'],
                ['name' => 'White/Black', 'code' => 'white-black', 'class' => 'bg-gradient-to-r from-gray-300 to-gray-800'],
                ['name' => 'Titanium Gray', 'code' => 'titanium', 'class' => 'bg-gray-500']
            ]),
            'memory_options' => json_encode([
                ['id' => '16/512', 'ram' => '16GB', 'storage' => '512GB', 'price' => 15999000],
                ['id' => '16/1TB', 'ram' => '16GB', 'storage' => '1TB', 'price' => 17999000]
            ]),
            'stock' => 50,
            'image_url' => 'https://via.placeholder.com/600x400?text=Xiaomi+17+Ultra',
            'is_featured' => true,
            'is_active' => true
        ]);

        // Product 2: Xiaomi 17
        Product::create([
            'name' => 'Xiaomi 17',
            'slug' => 'xiaomi-17',
            'description' => 'Xiaomi 17 flagship performance with amazing features.',
            'price' => 12999000,
            'old_price' => 14999000,
            'sku' => 'XM17-256',
            'category' => 'smartphone',
            'brand' => 'Xiaomi',
            'specifications' => json_encode([
                'chipset' => 'Snapdragon 8 Gen 4',
                'display' => '6.67" AMOLED 120Hz',
                'battery' => '5000mAh',
                'camera' => '50MP + 12MP + 8MP'
            ]),
            'color_options' => json_encode([
                ['name' => 'Blue/Pink', 'code' => 'blue-pink', 'class' => 'bg-gradient-to-r from-blue-500 to-pink-500'],
                ['name' => 'White/Black', 'code' => 'white-black', 'class' => 'bg-gradient-to-r from-gray-300 to-gray-800'],
                ['name' => 'Forest Green', 'code' => 'green', 'class' => 'bg-green-600']
            ]),
            'memory_options' => json_encode([
                ['id' => '12/256', 'ram' => '12GB', 'storage' => '256GB', 'price' => 12999000],
                ['id' => '12/512', 'ram' => '12GB', 'storage' => '512GB', 'price' => 14999000]
            ]),
            'stock' => 100,
            'image_url' => 'https://via.placeholder.com/600x400?text=Xiaomi+17',
            'is_featured' => true,
            'is_active' => true
        ]);
    }
}