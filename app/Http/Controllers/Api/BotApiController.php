<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BotApiController extends Controller
{
    /**
     * Verifikasi secret key dari bot WhatsApp
     */
    protected function verifyBotSecret(Request $request): bool
    {
        $secret = env('WA_GATEWAY_SECRET', 'kopi9_wa_secret_2026');
        
        $headerToken = $request->header('X-BOT-SECRET') ?? $request->bearerToken();
        if ($headerToken && hash_equals($secret, $headerToken)) {
            return true;
        }

        return false;
    }

    /**
     * 1. Tambah Produk Baru via WhatsApp
     */
    public function createProduct(Request $request)
    {
        if (!$this->verifyBotSecret($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized token'], 401);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:10240', // Maks 10MB
        ]);

        // Cari kategori yang cocok secara case-insensitive atau gunakan kategori pertama yang tersedia
        $rawCategoryName = trim($request->input('category', ''));
        $category = null;
        if (!empty($rawCategoryName)) {
            $category = Category::whereRaw('LOWER(name) = ?', [strtolower($rawCategoryName)])
                ->orWhere('slug', Str::slug($rawCategoryName))
                ->first();
        }

        if (!$category) {
            if (!empty($rawCategoryName)) {
                $category = Category::create([
                    'name' => $rawCategoryName,
                    'slug' => Str::slug($rawCategoryName),
                ]);
            } else {
                $category = Category::first() ?? Category::create([
                    'name' => 'Filter',
                    'slug' => 'filter',
                ]);
            }
        }

        // Buat slug unik
        $baseSlug = Str::slug($request->name);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // Tangani unggah gambar
        $imagePath = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $imagePath = 'storage/' . $path;
        }

        // Variasi ukuran (sizes) default jika tidak disertakan
        $price = (float) $request->price;
        $sizes = [
            ['size' => '250g', 'price' => $price],
            ['size' => '500g', 'price' => (float) ($price * 1.9)],
            ['size' => '1kg', 'price' => (float) ($price * 3.7)],
        ];

        if ($request->filled('sizes')) {
            $rawSizes = $request->input('sizes');
            if (is_string($rawSizes)) {
                $decoded = json_decode($rawSizes, true);
                if (is_array($decoded)) {
                    $sizes = $decoded;
                }
            } elseif (is_array($rawSizes)) {
                $sizes = $rawSizes;
            }
        }

        $product = Product::create([
            'category_id' => $category->id,
            'name' => $request->name,
            'slug' => $slug,
            'price' => $price,
            'sizes' => $sizes,
            'image_path' => $imagePath,
            'roast_level' => $request->input('roast_level', 'Medium'),
            'altitude' => $request->input('altitude', '1200-1500 mdpl'),
            'sensory_notes' => $request->input('sensory_notes', 'Floral, Sweet, Citrus'),
            'status' => 'AVAILABLE',
            'stock' => (int) ($request->input('stock', 15)),
            'bean_type' => $request->input('bean_type', 'Arabika'),
            'region' => $request->input('region', 'Indonesia'),
            'process' => $request->input('process', 'Washed'),
            'description' => $request->input('description', 'Kopi pilihan terbaik dari Toko Kopi Sembilan.'),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Produk '{$product->name}' berhasil ditambahkan ke website!",
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $product->stock,
                'category' => $category->name,
                'slug' => $product->slug,
                'url' => url('/product/' . $product->slug),
            ],
        ], 201);
    }

    /**
     * 2. Ambil Pesanan Terbaru
     */
    public function getRecentOrders(Request $request)
    {
        if (!$this->verifyBotSecret($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized token'], 401);
        }

        $limit = (int) $request->query('limit', 5);
        $orders = Order::latest()->take($limit)->get()->map(function ($order) {
            return [
                'transaction_id' => $order->transaction_id,
                'customer' => trim($order->first_name . ' ' . $order->last_name),
                'phone' => $order->phone,
                'total_paid' => (float) $order->total_paid,
                'status' => (string) $order->status,
                'payment_method' => $order->payment_method,
                'courier' => $order->courier,
                'date' => $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-',
            ];
        });

        $todayOrdersCount = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())->sum('total_paid');

        return response()->json([
            'success' => true,
            'today_summary' => [
                'count' => $todayOrdersCount,
                'revenue' => (float) $todayRevenue,
            ],
            'recent_orders' => $orders,
        ]);
    }

    /**
     * 3. Ambil Daftar Stok Produk
     */
    public function getProductsStock(Request $request)
    {
        if (!$this->verifyBotSecret($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized token'], 401);
        }

        $search = $request->query('q');
        $query = Product::select('id', 'name', 'stock', 'price', 'status', 'slug');

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        $products = $query->orderBy('stock', 'asc')->take(15)->get();

        return response()->json([
            'success' => true,
            'products' => $products,
        ]);
    }

    /**
     * 4. Update Cepat Stok / Harga Produk
     */
    public function updateProductQuick(Request $request)
    {
        if (!$this->verifyBotSecret($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized token'], 401);
        }

        $request->validate([
            'identifier' => 'required|string', // ID atau Nama produk
            'stock' => 'nullable|integer|min:0',
            'price' => 'nullable|numeric|min:0',
        ]);

        $identifier = $request->input('identifier');
        $product = null;

        if (is_numeric($identifier)) {
            $product = Product::find($identifier);
        }

        if (!$product) {
            $product = Product::where('name', 'LIKE', "%{$identifier}%")->first();
        }

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => "Produk dengan kata kunci '{$identifier}' tidak ditemukan.",
            ], 404);
        }

        $updates = [];
        if ($request->has('stock') && $request->stock !== null) {
            $product->stock = (int) $request->stock;
            $updates[] = "Stok: {$product->stock}";
        }

        if ($request->has('price') && $request->price !== null) {
            $product->price = (float) $request->price;
            $updates[] = "Harga: Rp " . number_format($product->price, 0, ',', '.');
        }

        $product->save();

        return response()->json([
            'success' => true,
            'message' => "Produk '{$product->name}' berhasil diperbarui! (" . implode(', ', $updates) . ")",
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'stock' => $product->stock,
                'price' => $product->price,
                'status' => $product->status,
            ],
        ]);
    }
}
