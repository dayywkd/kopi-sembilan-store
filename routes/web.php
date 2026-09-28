<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman Buyer / Pelanggan
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/lab', 'lab')->name('lab');
Route::redirect('/location', '/about', 301)->name('location');
Route::get('/reviews', [HomeController::class, 'reviews'])->name('reviews');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::post('/product/{product_id}/review', [ProductController::class, 'storeReview'])->name('product.review.store');

// Manajemen Keranjang Belanja (Local Storage Sync)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/items', [CartController::class, 'store'])->name('cart.items.store');
Route::patch('/cart/items', [CartController::class, 'update'])->name('cart.items.update');
Route::delete('/cart/items', [CartController::class, 'destroy'])->name('cart.items.destroy');
Route::post('/cart/sync', [CartController::class, 'sync'])->name('cart.sync');
Route::post('/cart/check-stock', [CartController::class, 'checkStock'])->name('cart.check_stock');

// Alur Checkout & Pelacakan Pesanan
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');

Route::middleware([\App\Http\Middleware\PreventOrderIndexing::class])->group(function () {
    Route::post('/order/process', [OrderController::class, 'process'])->name('order.process')->middleware('throttle:5,1');
    Route::get('/order/tracking', [OrderController::class, 'showTrackingForm'])->name('order.tracking.form');
    Route::post('/order/tracking', [OrderController::class, 'findOrder'])->name('order.tracking.search')->middleware('throttle:10,1');
    Route::get('/order/payment/{uuid}', [OrderController::class, 'payment'])->name('order.payment');
    Route::get('/order/tracking/{uuid}', [OrderController::class, 'tracking'])->name('order.tracking');
    Route::get('/order/{uuid}/status-json', [OrderController::class, 'statusJson'])->name('order.status.json');
    Route::post('/order/confirm-delivery/{uuid}', [OrderController::class, 'confirmDelivery'])->name('order.confirm_delivery');
    Route::post('/order/complete/{uuid}', [OrderController::class, 'confirmDelivery'])->name('order.complete');
    Route::post('/order/payment/{uuid}/proof', [OrderController::class, 'uploadPaymentProof'])->name('order.payment.proof')->middleware('throttle:5,1');
    Route::match(['get', 'post'], '/order/payment/{uuid}/confirm', [OrderController::class, 'confirmPayment'])->name('order.payment.confirm')->middleware('throttle:10,1');
    Route::get('/order/invoice/{uuid}/download', [OrderController::class, 'downloadInvoice'])->name('order.invoice.download');
});

// Halaman Kemitraan Wholesale B2B
Route::get('/wholesale', [HomeController::class, 'wholesale'])->name('wholesale');
Route::post('/wholesale', [HomeController::class, 'submitWholesale']);

// API RajaOngkir / Biteship
Route::get('/api/cities', [OrderController::class, 'getCities']);
Route::post('/api/shipping-cost', [OrderController::class, 'calculateShipping']);
Route::get('/api/biteship/search-areas', [OrderController::class, 'searchAreas']);
Route::post('/api/validate-coupon', [OrderController::class, 'validateCoupon'])->middleware('throttle:10,1');
Route::match(['get', 'post'], '/api/webhooks/biteship', [\App\Http\Controllers\BiteshipWebhookController::class, 'handle'])->name('biteship.webhook');

// Autentikasi Kustom
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Lupa Kata Sandi
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email')->middleware('throttle:5,1');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update')->middleware('throttle:5,1');

// Halaman Pelanggan (Protected)
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::post('/profile/update', [CustomerDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/addresses', [CustomerDashboardController::class, 'storeAddress'])->name('addresses.store');
    Route::post('/addresses/{address}/default', [CustomerDashboardController::class, 'setDefaultAddress'])->name('addresses.default');
    Route::delete('/addresses/{address}', [CustomerDashboardController::class, 'destroyAddress'])->name('addresses.destroy');
});

// Panel Admin (Protected - Filament Handles dashboard and CRUDs)
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/order/{transaction_id}/print', [AdminDashboardController::class, 'printReceipt'])->name('order.print');
    Route::get('/orders/{order}/payment-proof', [AdminDashboardController::class, 'paymentProof'])->name('order.payment-proof');
});
Route::middleware(['auth', 'is_admin'])->get('/admin/order/{transaction_id}/print-alias', [AdminDashboardController::class, 'printReceipt'])->name('admin.order.print-alias');

// Halaman Legal
Route::view('/privacy-policy', 'legal.privacy_policy')->name('legal.privacy');
Route::view('/terms-and-conditions', 'legal.terms_of_service')->name('legal.terms');
Route::view('/refund-policy', 'legal.refund_policy')->name('legal.refund');

// Pratinjau Halaman Maintenance
Route::get('/maintenance', [HomeController::class, 'maintenance'])->name('maintenance');

// Route Pengujian Halaman Error (Temporer)
Route::get('/test-error/{code}', [HomeController::class, 'testError']);

// Tes Pengiriman Email Real Resend.com (Langsung ke Inbox)
Route::get('/test-resend-email', [HomeController::class, 'testResendEmail']);

// Switch Language Route (ID / EN)
Route::get('/lang/{locale}', [HomeController::class, 'switchLanguage'])->name('lang.switch');

// Dynamic XML Sitemap for Google Search Indexing
Route::get('/favicon.ico', function () {
    $path = public_path('images/logo.jpg');
    if (!file_exists($path)) {
        $path = public_path('favicon.ico');
    }
    if (file_exists($path) && filesize($path) > 0) {
        $mime = mime_content_type($path) ?: 'image/x-icon';
        return response()->file($path, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
    abort(404);
});
Route::get('/sitemap.xml', function () {
    $products = \App\Models\Product::where('status', 'AVAILABLE')->latest()->get();
    $categories = \App\Models\Category::all();

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // Static Main Pages
    $staticPages = [
        ['url' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
        ['url' => url('/shop'), 'priority' => '0.9', 'changefreq' => 'daily'],
        ['url' => url('/about'), 'priority' => '0.9', 'changefreq' => 'weekly'],
        ['url' => url('/wholesale'), 'priority' => '0.9', 'changefreq' => 'weekly'],
        ['url' => url('/privacy-policy'), 'priority' => '0.2', 'changefreq' => 'monthly'],
        ['url' => url('/terms-and-conditions'), 'priority' => '0.2', 'changefreq' => 'monthly'],
        ['url' => url('/refund-policy'), 'priority' => '0.2', 'changefreq' => 'monthly'],
    ];

    foreach ($staticPages as $page) {
        $xml .= '<url>';
        $xml .= '<loc>' . htmlspecialchars($page['url']) . '</loc>';
        $xml .= '<changefreq>' . $page['changefreq'] . '</changefreq>';
        $xml .= '<priority>' . $page['priority'] . '</priority>';
        $xml .= '</url>';
    }

    // Dynamic Product Pages
    foreach ($products as $product) {
        $xml .= '<url>';
        $xml .= '<loc>' . htmlspecialchars(url('/product/' . $product->slug)) . '</loc>';
        $xml .= '<lastmod>' . ($product->updated_at ? $product->updated_at->tz('UTC')->toAtomString() : now()->toAtomString()) . '</lastmod>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>0.8</priority>';
        $xml .= '</url>';
    }

    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml');
});

// Direct Storage File Route (Menampilkan gambar otomatis tanpa butuh symlink)
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    
    $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';
    return response()->file($filePath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('storage.direct');

// Storage Link & Upload Setup Helper
Route::get('/fix-storage', function () {
    $results = [];
    $dirs = [
        storage_path('app/public'),
        storage_path('app/public/images'),
        storage_path('app/public/images/products'),
        storage_path('app/livewire-tmp'),
        storage_path('framework/cache'),
        storage_path('framework/sessions'),
        storage_path('framework/views'),
    ];
    
    foreach ($dirs as $dir) {
        if (!file_exists($dir)) {
            @mkdir($dir, 0775, true);
            $results[] = "Created directory: " . $dir;
        }
    }
    
    return response()->json([
        'status' => 'success',
        'message' => 'Direct Storage Route Active! Gambar produk akan langsung tampil tanpa perlu symlink.',
        'details' => $results,
        'app_public_exists' => file_exists(storage_path('app/public')),
    ]);
});

// API WhatsApp Bot Assistant (Toko Kopi Sembilan)
Route::prefix('api/bot')->group(function () {
    Route::post('/products', [\App\Http\Controllers\Api\BotApiController::class, 'createProduct']);
    Route::get('/orders', [\App\Http\Controllers\Api\BotApiController::class, 'getRecentOrders']);
    Route::get('/products', [\App\Http\Controllers\Api\BotApiController::class, 'getProductsStock']);
    Route::post('/products/update', [\App\Http\Controllers\Api\BotApiController::class, 'updateProductQuick']);
});


