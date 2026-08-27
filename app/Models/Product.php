<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($product) {
            $product->stock = max(0, (int) ($product->stock ?? 0));
            if ($product->stock <= 0) {
                $product->status = 'SOLD OUT';
            } else {
                $product->status = $product->status ?: 'AVAILABLE';
            }

            // Proteksi harga awal agar tidak pernah null
            if (!isset($product->price) || $product->price === null) {
                $product->price = 0;
            }

            // Proteksi & Normalisasi array harga varian ukuran (sizes)
            if (is_array($product->sizes) && count($product->sizes) > 0) {
                $sizes = array_values($product->sizes);
                foreach ($sizes as &$size) {
                    if (isset($size['price'])) {
                        $p = (float) str_replace(['.', ','], '', (string) $size['price']);
                        if ($p > 0 && $p < 1000) {
                            $p = $p * 1000;
                        }
                        while ($p > 1000000) {
                            $p = $p / 100;
                        }
                        $size['price'] = (float) $p;
                    }
                }
                $product->sizes = $sizes;

                // Auto-sync harga utama dari varian pertama
                $firstPrice = (float) ($sizes[0]['price'] ?? 0);
                if ($firstPrice > 0) {
                    $product->price = $firstPrice;
                }
            } else {
                // Sanitisasi harga utama jika tanpa varian
                $p = (float) str_replace(['.', ','], '', (string) ($product->price ?? 0));
                if ($p > 0 && $p < 1000) {
                    $p = $p * 1000;
                }
                while ($p > 1000000) {
                    $p = $p / 100;
                }
                $product->price = (float) $p;
            }

            // Fallback default untuk field teks jika kosong
            if (empty($product->altitude)) $product->altitude = '-';
            if (empty($product->roast_level)) $product->roast_level = 'Medium';
            if (empty($product->sensory_notes)) $product->sensory_notes = '-';
        });
    }

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'sizes',
        'image_path',
        'roast_level',
        'altitude',
        'sensory_notes',
        'status',
        'stock',
        'is_best_seller',
        'bean_type',
        'region',
        'process',
        'varietal',
        'description'
    ];

    protected $casts = [
        'sizes' => 'array',
    ];

    /**
     * Relasi ke model Category (Satu produk milik satu kategori)
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke model Review (Satu produk memiliki banyak ulasan)
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function allReviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * Mendapatkan rata-rata rating
     */
    public function getAverageRatingAttribute()
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    /**
     * Mendapatkan jumlah ulasan
     */
    public function getReviewsCountAttribute()
    {
        return $this->reviews()->count();
    }

    /**
     * Mendapatkan URL gambar produk yang valid (mendukung seeder & upload baru)
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image_path) {
            // Cek apakah ada file default berdasarkan slug (misal padma_card.webp)
            $slugWebp = 'images/products/' . $this->slug . '_card.webp';
            $slugPng = 'images/products/' . $this->slug . '_card.png';
            if (file_exists(public_path($slugWebp))) return asset($slugWebp);
            if (file_exists(public_path($slugPng))) return asset($slugPng);
            return asset('images/products/solaris_bright.jpg');
        }

        if (filter_var($this->image_path, FILTER_VALIDATE_URL)) {
            return $this->image_path;
        }

        $cleanPath = ltrim($this->image_path, '/');
        $webpPath = pathinfo($cleanPath, PATHINFO_DIRNAME) . '/' . pathinfo($cleanPath, PATHINFO_FILENAME) . '.webp';

        if (file_exists(public_path($webpPath))) {
            return asset($webpPath);
        }

        if (file_exists(public_path($cleanPath))) {
            return asset($cleanPath);
        }

        if (file_exists(public_path('storage/' . $cleanPath))) {
            return asset('storage/' . $cleanPath);
        }

        // Cek fallback slug jika file yang diupload tidak ditemukan
        $slugWebp = 'images/products/' . $this->slug . '_card.webp';
        $slugPng = 'images/products/' . $this->slug . '_card.png';
        if (file_exists(public_path($slugWebp))) return asset($slugWebp);
        if (file_exists(public_path($slugPng))) return asset($slugPng);

        return asset('storage/' . $cleanPath);
    }

    /**
     * Helper untuk memformat size varian kemasan
     */
    public static function formatSize(mixed $size): string
    {
        if (is_numeric($size)) {
            $val = (float) $size;
            if ($val >= 1000) {
                $kgVal = $val / 1000;
                return $kgVal . 'kg';
            }
            return $val . 'gr';
        }

        return (string) $size;
    }
}
