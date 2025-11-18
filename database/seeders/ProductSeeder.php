<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Adidas Ultraboost 22',
                'description' => 'Premium running shoes with advanced cushioning',
                'price' => 1500000,
                'category' => 'Men',
                'stock' => 50,
                'image' => '1.png',
                'is_active' => true,
            ],
            [
                'name' => 'Adidas NMD R1',
                'description' => 'Comfortable casual sneakers',
                'price' => 1200000,
                'category' => 'Men',
                'stock' => 40,
                'image' => '2.png',
                'is_active' => true,
            ],
            [
                'name' => 'Adidas Stan Smith',
                'description' => 'Classic white sneakers for women',
                'price' => 900000,
                'category' => 'Women',
                'stock' => 60,
                'image' => '3.png',
                'is_active' => true,
            ],
            [
                'name' => 'Adidas Gazelle',
                'description' => 'Retro style sneakers',
                'price' => 1100000,
                'category' => 'Unisex',
                'stock' => 35,
                'image' => '4.png',
                'is_active' => true,
            ],
            [
                'name' => 'Adidas Superstar',
                'description' => 'Iconic Adidas shoes',
                'price' => 1000000,
                'category' => 'Unisex',
                'stock' => 45,
                'image' => '5.png',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
