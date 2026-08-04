<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clean up legacy dummy categories if present
        Category::whereIn('slug', ['gear', 'subscriptions', 'roast-profile', 'single-origin', 'espresso-blends'])->delete();

        $categories = [
            'ESPRESSO',
            'FILTER'
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat)],
                ['name' => $cat]
            );
        }
    }
}
