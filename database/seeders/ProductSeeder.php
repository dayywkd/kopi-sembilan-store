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
        $filterCategory   = Category::where('slug', 'filter')->first();

        // =========================================================
        // 1. FILTER COFFEE PRODUCTS
        // =========================================================
        if ($filterCategory) {

            Product::updateOrCreate(
                ['slug' => 'padma'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Padma',
                    'price'         => 78000.00,
                    'sizes'         => [['size' => '100gr', 'price' => 78000]],
                    'image_path'    => '/images/products/padma_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1400 - 1700 MSAL',
                    'region'        => 'Patan Musara, Aceh, Indonesia',
                    'process'       => 'Natural',
                    'varietal'      => 'Ateng, Bourbon, P88',
                    'sensory_notes' => 'Vibrant Raspberry, Ripe Mango, Cherry, Crisp Apple, Smooth Brown Sugar',
                    'description'   => 'Padma Arabika presents a bright filter profile — vibrant raspberry, juicy mango, and a clean brown sugar finish.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'maresa'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Maresa',
                    'price'         => 78000.00,
                    'sizes'         => [['size' => '100gr', 'price' => 78000]],
                    'image_path'    => '/images/products/maresa_card.webp',
                    'roast_level'   => 'Medium-Light',
                    'altitude'      => '600 MSAL',
                    'region'        => 'Wonosalam, East Java, Indonesia',
                    'process'       => 'Mossto Natural',
                    'varietal'      => 'Dewevrel, Excelsa',
                    'sensory_notes' => 'Sarsaparilla, Strawberry Juice, Mango Candy, Bright Grape, Stevia',
                    'description'   => 'Maresa Excelsa — bold and exotic, with distinct sarsaparilla and strawberry juice character.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'nayara'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Nayara',
                    'price'         => 70000.00,
                    'sizes'         => [['size' => '100gr', 'price' => 70000]],
                    'image_path'    => '/images/products/nayara_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1800 MSAL',
                    'region'        => 'Argopuro, East Java, Indonesia',
                    'process'       => 'Hermetically Sealed Natural',
                    'varietal'      => 'Red Cattura & Lini S-795',
                    'sensory_notes' => 'Pineapple, Passion Fruit, Black Plum, Orange, Maple Syrup',
                    'description'   => 'Nayara brings tropical fruit acidity and deep plum sweetness for a clean, nuanced filter cup.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'pusporeso'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Pusporeso',
                    'price'         => 68000.00,
                    'sizes'         => [['size' => '100gr', 'price' => 68000]],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '800 - 1200 MSAL',
                    'region'        => 'Blitar, East Java, Indonesia',
                    'process'       => 'Natural',
                    'varietal'      => 'Arabica',
                    'sensory_notes' => 'Floral, Red Fruit, Citrus, Light Caramel',
                    'description'   => 'Pusporeso — a clean and approachable single origin from East Java with floral and citrus notes.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'velania'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Velania',
                    'price'         => 78000.00,
                    'sizes'         => [['size' => '100gr', 'price' => 78000]],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1200 - 1600 MSAL',
                    'region'        => 'Indonesia',
                    'process'       => 'Natural',
                    'varietal'      => 'Arabica',
                    'sensory_notes' => 'Jasmine, Peach, Bright Acidity, Sweet Finish',
                    'description'   => 'Velania is a delicate single origin with a jasmine-forward aroma and sweet peach finish.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'arumpala'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Arumpala',
                    'price'         => 76000.00,
                    'sizes'         => [['size' => '100gr', 'price' => 76000]],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Medium-Light',
                    'altitude'      => '1000 - 1400 MSAL',
                    'region'        => 'Indonesia',
                    'process'       => 'Washed',
                    'varietal'      => 'Arabica',
                    'sensory_notes' => 'Green Tea, Lemongrass, Stone Fruit, Clean Body',
                    'description'   => 'Arumpala delivers a clean, tea-like cup with subtle lemongrass and stone fruit character.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'arum-lathi'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Arum Lathi',
                    'price'         => 82000.00,
                    'sizes'         => [['size' => '100gr', 'price' => 82000]],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1400 - 1800 MSAL',
                    'region'        => 'Indonesia',
                    'process'       => 'Natural',
                    'varietal'      => 'Arabica',
                    'sensory_notes' => 'Rose, Berry, Dark Honey, Lingering Sweetness',
                    'description'   => 'Arum Lathi offers a floral-berry profile with a long, honey-sweet finish.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'prana'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Prana',
                    'price'         => 82000.00,
                    'sizes'         => [['size' => '100gr', 'price' => 82000]],
                    'image_path'    => '/images/products/prana_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1200 - 1600 MSAL',
                    'region'        => 'Indonesia',
                    'process'       => 'Natural',
                    'varietal'      => 'Arabica',
                    'sensory_notes' => 'Tropical Fruit, Pomelo, Grape, Syrupy Body',
                    'description'   => 'Prana is a vibrant, fruit-forward single origin with a syrupy tropical character.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'strawberry-jam'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Strawberry Jam',
                    'price'         => 162000.00,
                    'sizes'         => [['size' => '250gr', 'price' => 162000]],
                    'image_path'    => '/images/products/strawberryjam_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1400 - 1700 MSAL',
                    'region'        => 'Indonesia',
                    'process'       => 'Carbonic Maceration Natural',
                    'varietal'      => 'Arabica',
                    'sensory_notes' => 'Strawberry Jam, Ripe Red Cherry, Hibiscus, Brown Sugar',
                    'description'   => 'Strawberry Jam — a specialty natural with intense berry character. Exactly what the name says.',
                    'status'        => 'AVAILABLE',
                ]
            );

        }

        // =========================================================
        // 2. ESPRESSO COFFEE PRODUCTS
        // =========================================================
        if ($espressoCategory) {

            // Damara — updated with 3 sizes & corrected prices from photo
            Product::updateOrCreate(
                ['slug' => 'damara'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Damara',
                    'price'         => 50000.00,
                    'sizes'         => [
                        ['size' => '250G', 'price' => 50000],
                        ['size' => '500G', 'price' => 82500],
                        ['size' => '1kg',  'price' => 155000],
                    ],
                    'image_path'    => '/images/products/damara_card.webp',
                    'roast_level'   => 'Medium',
                    'altitude'      => '450 MSAL',
                    'region'        => 'Dampit, East Java, Indonesia',
                    'process'       => 'Natural',
                    'varietal'      => 'Mix',
                    'sensory_notes' => 'Rich Dark Chocolate, Brown Sugar, Roasted Nut',
                    'description'   => 'Damara — full-bodied espresso with dark chocolate and brown sugar. Consistent, reliable, and crowd-pleasing.',
                    'status'        => 'AVAILABLE',
                ]
            );

            // Rayana — prices unchanged, already correct
            Product::updateOrCreate(
                ['slug' => 'rayana'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Rayana',
                    'price'         => 167000.00,
                    'sizes'         => [
                        ['size' => '500gr', 'price' => 167000],
                        ['size' => '1kg',   'price' => 345000],
                    ],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Medium-Dark',
                    'altitude'      => '1200 - 1400m',
                    'region'        => 'Nusantara Blend',
                    'process'       => 'Washed & Natural',
                    'varietal'      => 'Arabica Blend',
                    'sensory_notes' => 'Dark Chocolate, Almond, Thick Body',
                    'description'   => 'Rayana blend — roasted for milk-based espresso. Velvety body, nutty sweetness, and a clean finish.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => '70-30-comercial'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => '70:30 Comercial',
                    'price'         => 181600.00,
                    'sizes'         => [['size' => '500gr', 'price' => 181600]],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Medium',
                    'altitude'      => '800 - 1400 MSAL',
                    'region'        => 'Nusantara Blend',
                    'process'       => 'Natural & Washed',
                    'varietal'      => 'Arabica 70% / Robusta 30%',
                    'sensory_notes' => 'Strong Body, Dark Chocolate, Caramel, Low Acidity',
                    'description'   => '70:30 Comercial — 70% Arabica, 30% Robusta. Built for commercial espresso with strong body and consistent extraction.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'arjuna'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Arjuna',
                    'price'         => 100000.00,
                    'sizes'         => [['size' => '250gr', 'price' => 100000]],
                    'image_path'    => '/images/products/arjuna_card.webp',
                    'roast_level'   => 'Medium',
                    'altitude'      => '1000 - 1400 MSAL',
                    'region'        => 'Indonesia',
                    'process'       => 'Natural',
                    'varietal'      => 'Arabica',
                    'sensory_notes' => 'Milk Chocolate, Hazelnut, Smooth Body, Sweet Aftertaste',
                    'description'   => 'Arjuna — smooth, balanced espresso with milk chocolate and hazelnut notes. A solid everyday drinker.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'nuta'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Nuta',
                    'price'         => 345000.00,
                    'sizes'         => [['size' => '1kg', 'price' => 345000]],
                    'image_path'    => '/images/products/nuta_card.webp',
                    'roast_level'   => 'Medium-Dark',
                    'altitude'      => '1200 - 1500 MSAL',
                    'region'        => 'Nusantara Blend',
                    'process'       => 'Natural',
                    'varietal'      => 'Arabica Blend',
                    'sensory_notes' => 'Walnut, Dark Cocoa, Smoky, Full Body',
                    'description'   => 'Nuta is a premium dark-roast espresso blend built for high-volume use — powerful body, long finish.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'houseblend-50-50'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Houseblend 50/50',
                    'price'         => 143500.00,
                    'sizes'         => [['size' => '500gr', 'price' => 143500]],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Medium',
                    'altitude'      => '800 - 1200 MSAL',
                    'region'        => 'Nusantara Blend',
                    'process'       => 'Natural & Washed',
                    'varietal'      => 'Arabica 50% / Robusta 50%',
                    'sensory_notes' => 'Chocolate, Earthy, Balanced Body, Caramel Sweetness',
                    'description'   => 'Houseblend 50/50 — half Arabica, half Robusta. Great for espresso, milk drinks, and commercial brewing.',
                    'status'        => 'AVAILABLE',
                ]
            );

        }
    }
}

