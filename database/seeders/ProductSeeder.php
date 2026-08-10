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
        // 1. FILTER COFFEE PRODUCTS (Sizes: 100gr, 200gr)
        // =========================================================
        if ($filterCategory) {

            Product::updateOrCreate(
                ['slug' => 'nayara'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Nayara',
                    'price'         => 70000.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '100gr', 'price' => 70000],
                        ['size' => '200gr', 'price' => 134000],
                    ],
                    'image_path'    => '/images/products/nayara_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1800 MASL',
                    'region'        => 'Jawa Timur',
                    'process'       => 'Hermetically Sealed Natural',
                    'varietal'      => 'Red Cattura & Lini S-795',
                    'sensory_notes' => 'Pineapple, Passion Fruit, Blackplum, Orange, Maple Syrup',
                    'description'   => 'Menghadirkan keunikan rasa dengan dominasi aroma pineapple, passion fruit, black plum, orange, maple syrup. Biji kopi pilihan ini disangrai dengan presisi tinggi di roastery kami untuk mengeluarkan keseimbangan rasa yang optimal.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'velania'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Velania',
                    'price'         => 78000.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '100gr', 'price' => 78000],
                        ['size' => '200gr', 'price' => 150000],
                    ],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1300 - 1600 MASL',
                    'region'        => 'Karo, Sumatera',
                    'process'       => 'Wethulled',
                    'varietal'      => 'Catimor',
                    'sensory_notes' => 'Floral, Tea Rose, Intense Jasmine, Chocolate',
                    'description'   => 'Velania — floral elegance featuring tea rose and intense jasmine aroma backed by a smooth chocolate base.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'arumpala'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Arumpala',
                    'price'         => 76000.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '100gr', 'price' => 76000],
                        ['size' => '200gr', 'price' => 146000],
                    ],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Medium-Light',
                    'altitude'      => '1850 - 2100 MASL',
                    'region'        => 'Oromia, Ethiopia',
                    'process'       => 'Washed',
                    'varietal'      => 'Heirloom',
                    'sensory_notes' => 'Grapes, Tea Like, Papaya, Cardamon',
                    'description'   => 'Arumpala Ethiopian single origin — tea-like clarity with grape, papaya, and subtle cardamom spice.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'maresa'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Maresa',
                    'price'         => 78000.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '100gr', 'price' => 78000],
                        ['size' => '200gr', 'price' => 150000],
                    ],
                    'image_path'    => '/images/products/maresa_card.webp',
                    'roast_level'   => 'Medium-Light',
                    'altitude'      => '600 MASL',
                    'region'        => 'Wonosalam, Jawa Timur',
                    'process'       => 'Mossto Natural Lot 13',
                    'varietal'      => 'Dewevrel, Excelsa',
                    'sensory_notes' => 'Sarsaparilla, Strawberry Juice, Mango Candy, Crimson Grapes, Stevia',
                    'description'   => 'Maresa Excelsa — bold and exotic, with distinct sarsaparilla, strawberry juice, mango candy, and stevia sweetness.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'arum-lathi'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Arum Lathi',
                    'price'         => 82000.00,
                    'stock'         => 0,
                    'sizes'         => [
                        ['size' => '100gr', 'price' => 82000],
                        ['size' => '200gr', 'price' => 158000],
                    ],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1400 MASL',
                    'region'        => 'Ijen, Jawa Timur',
                    'process'       => 'Infused Fullwash',
                    'varietal'      => 'Mix Variety',
                    'sensory_notes' => 'Jasmine Tea, Apple Rock Sugar',
                    'description'   => 'Arum Lathi — delicate jasmine tea notes balanced with clean apple rock sugar sweetness.',
                    'status'        => 'SOLD OUT',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'pusporeso'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Pusporeso',
                    'price'         => 68000.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '100gr', 'price' => 68000],
                        ['size' => '200gr', 'price' => 130000],
                    ],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1200 - 1400 MSAL',
                    'region'        => 'Tengger, East Java, Indonesia',
                    'process'       => 'Hermetically Sealed Natural with Mossto',
                    'varietal'      => 'Typica',
                    'sensory_notes' => 'Stone Fruit-Apple, Pear, Lychee, Citrus, Floral',
                    'description'   => 'Pusporeso — complex fruit character with apple, lychee, pear, and vibrant citrus floral notes.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'padma'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Padma',
                    'price'         => 78000.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '100gr', 'price' => 78000],
                        ['size' => '200gr', 'price' => 150000],
                    ],
                    'image_path'    => '/images/products/padma_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1400 - 1700 MSAL',
                    'region'        => 'Patan Musara, Aceh, Indonesia',
                    'process'       => 'Natural',
                    'varietal'      => 'Ateng, Bourbon, P88',
                    'sensory_notes' => 'Raspberry, Mango, Cherry, Apple, Brown Sugar',
                    'description'   => 'Padma Arabika presents a bright filter profile — vibrant raspberry, juicy mango, and a clean brown sugar finish.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'prana'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Prana',
                    'price'         => 82000.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '100gr', 'price' => 82000],
                        ['size' => '200gr', 'price' => 158000],
                    ],
                    'image_path'    => '/images/products/prana_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1300 MASL',
                    'region'        => 'Buleleng, Bali, Indonesia',
                    'process'       => 'Infused Natural',
                    'varietal'      => 'Kopyol, Lini-S',
                    'sensory_notes' => 'Peach, Jasmine, Stonefruit, Pineapple',
                    'description'   => 'Prana is a vibrant, fruit-forward single origin with syrupy tropical stonefruit and pineapple notes.',
                    'status'        => 'AVAILABLE',
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'atsu'],
                [
                    'category_id'   => $filterCategory->id,
                    'name'          => 'Atsu',
                    'price'         => 85000.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '100gr', 'price' => 85000],
                        ['size' => '200gr', 'price' => 164000],
                    ],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1300 MASL',
                    'region'        => 'Central Valley, Costa Rica',
                    'process'       => 'Natural',
                    'varietal'      => 'Catuai, Caturra',
                    'sensory_notes' => 'Red Wine, Grape, Berry',
                    'description'   => 'Atsu Costa Rica — rich red wine acidity with juicy dark grape and berry sweetness.',
                    'status'        => 'AVAILABLE',
                ]
            );

        }

        // =========================================================
        // 2. ESPRESSO COFFEE PRODUCTS
        // =========================================================
        if ($espressoCategory) {

            // Kalena (Robusta - SOLD OUT)
            Product::updateOrCreate(
                ['slug' => 'kalena'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Kalena',
                    'price'         => 87500.00,
                    'stock'         => 0,
                    'sizes'         => [
                        ['size' => '500gr', 'price' => 87500],
                        ['size' => '1kg',   'price' => 155000],
                    ],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Medium-Dark',
                    'altitude'      => '600 - 850 MASL',
                    'region'        => 'Temanggung',
                    'process'       => 'Natural',
                    'varietal'      => 'Mix',
                    'sensory_notes' => 'Dark Chocolate, Brown Sugar, Nutty',
                    'description'   => 'Menghadirkan keunikan rasa dengan dominasi aroma dark chocolate, brown sugar, nutty. Biji kopi pilihan ini disangrai dengan presisi tinggi di roastery kami untuk mengeluarkan keseimbangan rasa yang optimal.',
                    'status'        => 'SOLD OUT',
                ]
            );

            // Damara (Robusta)
            Product::updateOrCreate(
                ['slug' => 'damara'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Damara',
                    'price'         => 87500.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '500gr', 'price' => 87500],
                        ['size' => '1kg',   'price' => 155000],
                    ],
                    'image_path'    => '/images/products/damara_card.webp',
                    'roast_level'   => 'Medium',
                    'altitude'      => '600 - 850 MASL',
                    'region'        => 'Dampit',
                    'process'       => 'Natural',
                    'varietal'      => 'Mix',
                    'sensory_notes' => 'Dark Chocolate, Brown Sugar, Nutty',
                    'description'   => 'Menghadirkan keunikan rasa dengan dominasi aroma dark chocolate, brown sugar, nutty. Biji kopi pilihan ini disangrai dengan presisi tinggi di roastery kami untuk mengeluarkan keseimbangan rasa yang optimal.',
                    'status'        => 'AVAILABLE',
                ]
            );

            // Strawberry Jam (Arabika - Moved to Espresso category as per pricelist)
            Product::updateOrCreate(
                ['slug' => 'strawberry-jam'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Strawberry Jam',
                    'price'         => 162000.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '250gr', 'price' => 162000],
                        ['size' => '500gr', 'price' => 273000],
                        ['size' => '1kg',   'price' => 455000],
                    ],
                    'image_path'    => '/images/products/strawberryjam_card.webp',
                    'roast_level'   => 'Light',
                    'altitude'      => '1400 - 1700 MSAL',
                    'region'        => 'Indonesia',
                    'process'       => 'Carbonic Maceration Natural',
                    'varietal'      => 'Strawberry Jam, Orange, Like Honey',
                    'sensory_notes' => 'Strawberry Cake, Orange, Sweet Caramel',
                    'description'   => 'Our Signature Blend — White: Strawberry cake, orange, sweet caramel. Distinctive strawberry jam character with smooth sweetness.',
                    'status'        => 'AVAILABLE',
                ]
            );

            // Arjuna (Arabika)
            Product::updateOrCreate(
                ['slug' => 'arjuna'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Arjuna',
                    'price'         => 180000.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '500gr', 'price' => 180000],
                        ['size' => '1kg',   'price' => 340000],
                    ],
                    'image_path'    => '/images/products/arjuna_card.webp',
                    'roast_level'   => 'Medium',
                    'altitude'      => '1100 - 1300 MASL',
                    'region'        => 'Arjuna, Jawa Timur',
                    'process'       => 'Anaerobic Natural',
                    'varietal'      => 'Lini-S & Typica',
                    'sensory_notes' => 'Orange, Starfruit, Cherry, Plum, Black Tea, Brown Sugar',
                    'description'   => 'Arjuna Arabika — vibrant acidity of orange, starfruit, plum, and black tea with deep brown sugar finish.',
                    'status'        => 'AVAILABLE',
                ]
            );

            // Rayana (Arabika)
            Product::updateOrCreate(
                ['slug' => 'rayana'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Rayana',
                    'price'         => 182500.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '500gr', 'price' => 182500],
                        ['size' => '1kg',   'price' => 345000],
                    ],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Medium-Dark',
                    'altitude'      => '1800 MASL',
                    'region'        => 'Jawa Timur',
                    'process'       => 'Hermetically Sealed Natural',
                    'varietal'      => 'Red Cattura & Lini S-795',
                    'sensory_notes' => 'Pineapple, Passion Fruit, Blackplum, Orange, Maple Syrup',
                    'description'   => 'Rayana — tropical sweetness with pineapple, passion fruit, black plum, and maple syrup notes.',
                    'status'        => 'AVAILABLE',
                ]
            );

            // Nuta (Arabika)
            Product::updateOrCreate(
                ['slug' => 'nuta'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Nuta',
                    'price'         => 182500.00,
                    'stock'         => 100,
                    'sizes'         => [
                        ['size' => '500gr', 'price' => 182500],
                        ['size' => '1kg',   'price' => 345000],
                    ],
                    'image_path'    => '/images/products/nuta_card.webp',
                    'roast_level'   => 'Medium-Dark',
                    'altitude'      => '500 - 1200 MSAL',
                    'region'        => 'Cerrado Mineiro, Brazil',
                    'process'       => 'Natural',
                    'varietal'      => 'Bourbon, Caturra, Catuai',
                    'sensory_notes' => 'Sweet, Low Acidity, Chocolate, Nut',
                    'description'   => 'Nuta — sweet Brazilian single origin with low acidity, rich chocolate, and smooth roasted nut finish.',
                    'status'        => 'AVAILABLE',
                ]
            );

            // 70:30 Comercial
            Product::updateOrCreate(
                ['slug' => '70-30-comercial'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => '70:30 Comercial',
                    'price'         => 181600.00,
                    'stock'         => 100,
                    'sizes'         => [['size' => '500gr', 'price' => 181600]],
                    'image_path'    => '/images/products/coffe_beans_card.webp',
                    'roast_level'   => 'Medium',
                    'altitude'      => '800 - 1400 MSAL',
                    'region'        => 'Nusantara Blend',
                    'process'       => 'Natural & Washed',
                    'varietal'      => 'Arabica 70% / Robusta 30%',
                    'sensory_notes' => 'Strong Body, Dark Chocolate, Caramel, Low Acidity',
                    'description'   => 'Menghadirkan keunikan rasa dengan dominasi aroma strong body, dark chocolate, caramel, low acidity. Biji kopi pilihan ini disangrai dengan presisi tinggi di roastery kami untuk mengeluarkan keseimbangan rasa yang optimal.',
                    'status'        => 'AVAILABLE',
                ]
            );

            // Houseblend 50/50
            Product::updateOrCreate(
                ['slug' => 'houseblend-50-50'],
                [
                    'category_id'   => $espressoCategory->id,
                    'name'          => 'Houseblend 50/50',
                    'price'         => 143500.00,
                    'stock'         => 100,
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
