<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            'Elektronik' => [
                ['name' => 'Smartphone Galaxy A55', 'price' => 5499000, 'stock' => 25],
                ['name' => 'Laptop Ultrabook 14"', 'price' => 8999000, 'stock' => 12],
                ['name' => 'Headphone Bluetooth', 'price' => 499000, 'stock' => 60],
                ['name' => 'Smartwatch Sport', 'price' => 1299000, 'stock' => 40],
            ],
            'Fashion' => [
                ['name' => 'Kemeja Flanel Pria', 'price' => 159000, 'stock' => 80],
                ['name' => 'Sepatu Sneakers Wanita', 'price' => 349000, 'stock' => 50],
                ['name' => 'Tas Ransel Kasual', 'price' => 229000, 'stock' => 35],
            ],
            'Makanan & Minuman' => [
                ['name' => 'Kopi Arabika 200gr', 'price' => 75000, 'stock' => 100],
                ['name' => 'Teh Hijau Premium', 'price' => 45000, 'stock' => 120],
                ['name' => 'Cokelat Bar Dark 70%', 'price' => 32000, 'stock' => 150],
            ],
            'Kesehatan & Kecantikan' => [
                ['name' => 'Serum Wajah Vitamin C', 'price' => 129000, 'stock' => 70],
                ['name' => 'Masker Wajah (10 pcs)', 'price' => 59000, 'stock' => 90],
            ],
            'Olahraga' => [
                ['name' => 'Matras Yoga Anti Slip', 'price' => 189000, 'stock' => 45],
                ['name' => 'Dumbbell Set 10kg', 'price' => 275000, 'stock' => 30],
            ],
            'Buku & Alat Tulis' => [
                ['name' => 'Notebook A5 Hardcover', 'price' => 38000, 'stock' => 200],
                ['name' => 'Pulpen Gel (12 pcs)', 'price' => 42000, 'stock' => 180],
            ],
        ];

        foreach ($products as $categoryName => $items) {
            $category = Category::where('name', $categoryName)->first();

            foreach ($items as $item) {
                Product::create([
                    'category_id' => $category?->id,
                    'name' => $item['name'],
                    'description' => 'Produk '.$item['name'].' berkualitas dengan harga terbaik.',
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image' => 'https://placehold.co/400x300?text='.urlencode($item['name']),
                ]);
            }
        }
    }
}
