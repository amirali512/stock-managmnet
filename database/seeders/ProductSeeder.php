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
                'name' => 'iPhone 15 Pro',
                'description' => 'The latest iPhone with advanced camera system and A17 Pro chip.',
                'price' => 999.99,
                'stock_quantity' => 25,
                'sku' => 'IPH15-PRO-128',
                'category' => 'Electronics',
                'is_active' => true,
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'description' => 'Premium Android smartphone with AI-powered features.',
                'price' => 899.99,
                'stock_quantity' => 18,
                'sku' => 'SGS24-256',
                'category' => 'Electronics',
                'is_active' => true,
            ],
            [
                'name' => 'MacBook Pro 16"',
                'description' => 'Powerful laptop for professionals with M3 Pro chip.',
                'price' => 2499.99,
                'stock_quantity' => 8,
                'sku' => 'MBP16-M3PRO',
                'category' => 'Electronics',
                'is_active' => true,
            ],
            [
                'name' => 'Nike Air Max 270',
                'description' => 'Comfortable running shoes with Air Max technology.',
                'price' => 150.00,
                'stock_quantity' => 45,
                'sku' => 'NAM270-BLK-10',
                'category' => 'Footwear',
                'is_active' => true,
            ],
            [
                'name' => 'Adidas Ultraboost 22',
                'description' => 'High-performance running shoes with Boost technology.',
                'price' => 180.00,
                'stock_quantity' => 32,
                'sku' => 'AUB22-WHT-9',
                'category' => 'Footwear',
                'is_active' => true,
            ],
            [
                'name' => 'Levi\'s 501 Original Jeans',
                'description' => 'Classic straight-fit jeans in blue denim.',
                'price' => 89.99,
                'stock_quantity' => 67,
                'sku' => 'LV501-BLU-32',
                'category' => 'Clothing',
                'is_active' => true,
            ],
            [
                'name' => 'Uniqlo Heattech T-Shirt',
                'description' => 'Thermal t-shirt for cold weather comfort.',
                'price' => 19.99,
                'stock_quantity' => 120,
                'sku' => 'UHT-TS-WHT-M',
                'category' => 'Clothing',
                'is_active' => true,
            ],
            [
                'name' => 'Sony WH-1000XM5 Headphones',
                'description' => 'Noise-canceling wireless headphones with premium sound.',
                'price' => 399.99,
                'stock_quantity' => 15,
                'sku' => 'SWH1000XM5',
                'category' => 'Electronics',
                'is_active' => true,
            ],
            [
                'name' => 'Apple Watch Series 9',
                'description' => 'Smartwatch with health monitoring and fitness tracking.',
                'price' => 399.99,
                'stock_quantity' => 22,
                'sku' => 'AWS9-GPS-45',
                'category' => 'Electronics',
                'is_active' => true,
            ],
            [
                'name' => 'Discontinued Product',
                'description' => 'This product is no longer available.',
                'price' => 99.99,
                'stock_quantity' => 0,
                'sku' => 'DISC-001',
                'category' => 'Discontinued',
                'is_active' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}