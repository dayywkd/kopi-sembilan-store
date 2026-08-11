<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Product;

return new class extends Migration
{
    public function up(): void
    {
        $products = Product::all();
        foreach ($products as $product) {
            $saveNeeded = false;

            if ($product->price > 0 && $product->price < 1000) {
                $product->price = (float) $product->price * 1000;
                $saveNeeded = true;
            }

            if (is_array($product->sizes)) {
                $sizes = $product->sizes;
                foreach ($sizes as &$size) {
                    if (isset($size['price'])) {
                        $p = (float) str_replace(['.', ','], '', (string)$size['price']);
                        if ($p > 0 && $p < 1000) {
                            $size['price'] = $p * 1000;
                            $saveNeeded = true;
                        }
                    }
                }
                if ($saveNeeded) {
                    $product->sizes = $sizes;
                }
            }

            if ($saveNeeded) {
                $product->save();
            }
        }
    }

    public function down(): void
    {
        // No reversal needed
    }
};
