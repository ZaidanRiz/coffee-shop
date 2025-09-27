<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Espresso',
                'description' => 'Kopi espresso classic dengan rasa yang kuat dan aroma yang menggoda.',
                'price' => 25000,
                'image' => 'espresso.jpg',
                'category' => 'Hot Coffee',
                'is_featured' => true,
            ],
            [
                'name' => 'Cappuccino',
                'description' => 'Perpaduan sempurna antara espresso, steamed milk, dan foam yang creamy.',
                'price' => 35000,
                'image' => 'cappuccino.jpg',
                'category' => 'Hot Coffee',
                'is_featured' => true,
            ],
            [
                'name' => 'Latte',
                'description' => 'Smooth dan creamy dengan kombinasi espresso dan steamed milk.',
                'price' => 40000,
                'image' => 'latte.jpg',
                'category' => 'Hot Coffee',
                'is_featured' => true,
            ],
            [
                'name' => 'Cold Brew',
                'description' => 'Kopi dingin yang diseduh dengan metode cold extraction selama 12 jam.',
                'price' => 30000,
                'image' => 'coldbrew.jpg',
                'category' => 'Cold Coffee',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}