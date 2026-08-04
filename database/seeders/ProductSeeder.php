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
        // Delete legacy dummy non-coffee products
        Product::whereIn('slug', ['v60-copper-dripper', 'signature-monthly-subscription'])->delete();

        $espressoCategory = Category::where('slug', 'espresso')->first();
        $filterCategory = Category::where('slug', 'filter')->first();

        // If fallback needed when category not created yet
        $defaultCategory = $espressoCategory ?: Category::first();

        // 1. FILTER COFFEE PRODUCTS
        if ($filterCategory) {
            Product::updateOrCreate(
                ['slug' => 'padma'],
                [
                    'category_id' => $filterCategory->id,
                    'name' => 'Padma',
                    'price' => 78000.00,
                    'sizes' => [
                        ['size' => '100gr', 'price' => 78000]
                    ],
                    'image_path' => '/images/products/padma_card.png',
                    'roast_level' => 'Light',
                    'altitude' => '1400 - 1700 MSAL',
                    'region' => 'Patan Musara, Aceh, Indonesia',
                    'process' => 'Natural',
                    'varietal' => 'Ateng, Bourbon, P88',
                    'sensory_notes' => 'Vibrant Raspberry, Ripe Mango, Cherry, Crisp Apple, Smooth Brown Sugar',
                    'description' => 'This Padma Arabika presents a bright and expressive filter profile, opening with vibrant raspberry notes that bring lively sweetness and a juicy character to the cup.',
                    'status' => 'AVAILABLE'
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'maresa'],
                [
                    'category_id' => $filterCategory->id,
                    'name' => 'Maresa',
                    'price' => 78000.00,
                    'sizes' => [
                        ['size' => '100gr', 'price' => 78000]
                    ],
                    'image_path' => '/images/products/maresa_card.png',
                    'roast_level' => 'Medium-Light',
                    'altitude' => '600 MSAL',
                    'region' => 'Wonosalam, East Java, Indonesia',
                    'process' => 'Mossto natural',
                    'varietal' => 'Dewevrel, Excelsa',
                    'sensory_notes' => 'Distinctive Sarsaparilla, Strawberry Juice, Mango Candy, Bright Grape, Stevia',
                    'description' => 'Maresa Excelsa delivers a bold and exotic flavor experience with distinct notes of sarsaparilla and strawberry juice.',
                    'status' => 'AVAILABLE'
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'nayara'],
                [
                    'category_id' => $filterCategory->id,
                    'name' => 'Nayara',
                    'price' => 70000.00,
                    'sizes' => [
                        ['size' => '100gr', 'price' => 70000]
                    ],
                    'image_path' => '/images/products/nayara_card.png',
                    'roast_level' => 'Light',
                    'altitude' => '1800 MSAL',
                    'region' => 'Argopuro, East Java, Indonesia',
                    'process' => 'Hermetically sealed natural',
                    'varietal' => 'Red cattura & Lini S-795',
                    'sensory_notes' => 'Vibrant Pineapple, Passion Fruit, Black Plum, Orange, Maple Syrup',
                    'description' => 'Nayara offers tropical fruit acidity paired with deep plum sweetness for a clean, nuanced filter cup.',
                    'status' => 'AVAILABLE'
                ]
            );
        }

        // 2. ESPRESSO COFFEE PRODUCTS
        if ($espressoCategory) {
            Product::updateOrCreate(
                ['slug' => 'damara'],
                [
                    'category_id' => $espressoCategory->id,
                    'name' => 'Damara',
                    'price' => 80000.00,
                    'sizes' => [
                        ['size' => '500gr', 'price' => 80000],
                        ['size' => '1kg', 'price' => 148000]
                    ],
                    'image_path' => '/images/products/damara_card.png',
                    'roast_level' => 'Medium',
                    'altitude' => '450 MSAL',
                    'region' => 'Dampit, East Java, Indonesia',
                    'process' => 'Natural',
                    'varietal' => 'Mix',
                    'sensory_notes' => 'Rich Dark Chocolate, Brown Sugar, Roasted Nut',
                    'description' => 'Damara is formulated for a rich, full-bodied espresso with prominent dark chocolate and warm brown sugar finish.',
                    'status' => 'AVAILABLE'
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'rayana'],
                [
                    'category_id' => $espressoCategory->id,
                    'name' => 'Rayana',
                    'price' => 167000.00,
                    'sizes' => [
                        ['size' => '500gr', 'price' => 167000],
                        ['size' => '1kg', 'price' => 345000]
                    ],
                    'image_path' => 'images/products/sembilan_zero.jpg',
                    'roast_level' => 'Medium-Dark',
                    'altitude' => '1200 - 1400m',
                    'region' => 'Nusantara Blend',
                    'process' => 'Washed & Natural',
                    'varietal' => 'Arabica Blend',
                    'sensory_notes' => 'Dark Chocolate, Almond, Thick Body',
                    'description' => 'Rayana blend is roasted specifically for milk-based espresso drinks, featuring velvety body and nutty sweetness.',
                    'status' => 'AVAILABLE'
                ]
            );
        }
    }
}
