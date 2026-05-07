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
        //
        Product::create([
            'img' => 'https://example.com/img1.jpg',
            'brand' => 'Nike',
            'title' => 'Nike Running Shoes',
            'rating' => 4.5,
            'reviews' => 120,
            'sellPrice' => 2999.00,
            'orders' => 50,
            'mrp' => 3999.00,
            'discount' => 25,
            'category' => 'Shoes',
        ],
        [
            'img' => 'https://example.com/img2.jpg',
            'brand' => 'Adidas',
            'title' => 'Adidas Running Shoes',
            'rating' => 4.5,
            'reviews' => 120,
            'sellPrice' => 2999.00,
            'orders' => 50,
            'mrp' => 3999.00,
            'discount' => 25,
            'category' => 'Shoes',
        ]);

    }
}


