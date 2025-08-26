<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'title' => 'Glamour Shirt Dress For Women',
                'description' => 'Stylish dress for women',
                'price' => 85,
                'old_price' => 100,
                'category_id' => 2,
                'user_id' => 1,
                'image' => 'products/dress.jpg',
                'approved' => true,
            ],
            [
                'title' => 'Jeans for Women - Denim',
                'description' => 'Trendy blue jeans',
                'price' => 249,
                'old_price' => 299,
                'category_id' => 2,
                'user_id' => 1,
                'image' => 'products/jeans.jpg',
                'approved' => true,
            ],
            [
                'title' => 'Black Wool Beanie',
                'description' => 'Winter beanie for men & women',
                'price' => 51,
                'category_id' => 4,
                'user_id' => 1,
                'image' => 'products/beanie.jpg',
                'approved' => true,
            ],
            [
                'title' => 'Laptop Backpack',
                'description' => 'Strong and stylish backpack',
                'price' => 100,
                'old_price' => 130,
                'category_id' => 4,
                'user_id' => 1,
                'image' => 'products/backpack.jpg',
                'approved' => true,
            ],
            [
                'title' => 'Red Dress',
                'description' => 'Elegant red dress for special occasions',
                'price' => 120,
                'old_price' => 160,
                'category_id' => 2,
                'user_id' => 1,
                'image' => 'products/red_dress.jpg',
                'approved' => true,
            ],
            [
                'title' => 'Blue Jacket',
                'description' => 'Winter blue jacket with hood',
                'price' => 200,
                'category_id' => 1,
                'user_id' => 1,
                'image' => 'products/blue_jacket.jpg',
                'approved' => true,
            ],
            [
                'title' => 'White Sneakers',
                'description' => 'Comfortable sneakers for everyday wear',
                'price' => 150,
                'old_price' => 180,
                'category_id' => 5,
                'user_id' => 1,
                'image' => 'products/white_sneakers.jpg',
                'approved' => true,
            ],
            [
                'title' => 'Black T-Shirt',
                'description' => 'Casual cotton t-shirt',
                'price' => 80,
                'category_id' => 1,
                'user_id' => 1,
                'image' => 'products/black_tshirt.jpg',
                'approved' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
