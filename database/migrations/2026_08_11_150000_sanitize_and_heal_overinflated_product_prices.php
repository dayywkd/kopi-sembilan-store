<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Product;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $products = Product::all();
        foreach ($products as $product) {
            $saveNeeded = false;

            // 1. Sanitize & heal sizes array if present
            if (is_array($product->sizes) && count($product->sizes) > 0) {
                $sizes = $product->sizes;
                foreach ($sizes as &$size) {
                    if (isset($size['price'])) {
                        $p = (float) str_replace(['.', ','], '', (string) $size['price']);
                        
                        // Fix under-inflated (e.g. 78 -> 78000)
                        if ($p > 0 && $p < 1000) {
                            $p = $p * 1000;
                            $saveNeeded = true;
                        }
                        
                        // Fix over-inflated (e.g. 7800000 -> 78000)
                        while ($p > 1000000) {
                            $p = $p / 100;
                            $saveNeeded = true;
                        }

                        $size['price'] = (float) $p;
                    }
                }
                $product->sizes = $sizes;

                // Sync main price from first variant size
                $firstVariantPrice = (float) ($sizes[0]['price'] ?? 0);
                if ($firstVariantPrice > 0 && $product->price != $firstVariantPrice) {
                    $product->price = $firstVariantPrice;
                    $saveNeeded = true;
                }
            } else {
                // If no sizes present, heal main price directly
                $p = (float) str_replace(['.', ','], '', (string) $product->price);
                if ($p > 0 && $p < 1000) {
                    $p = $p * 1000;
                    $saveNeeded = true;
                }
                while ($p > 1000000) {
                    $p = $p / 100;
                    $saveNeeded = true;
                }
                if ($product->price != $p) {
                    $product->price = $p;
                    $saveNeeded = true;
                }
            }

            if ($saveNeeded) {
                $product->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reversal needed
    }
};
