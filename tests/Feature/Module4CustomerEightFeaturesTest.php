<?php

namespace Tests\Feature;

use App\Mail\OrderCreated;
use App\Mail\OrderStatusChanged;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Courier;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Integration & Unit Verification Suite (Modul 4) untuk seluruh 8 Fitur In-Scope Pelanggan
 * Toko Kopi Sembilan Store (sinkron dengan Modul 1, 2, dan 3).
 *
 * Justifikasi Integration Testing (sesuai Modul 4 hal. 35):
 * Fitur autentikasi, katalog, keranjang/checkout, ongkir otomatis, unggah bukti bayar, dan
 * pelacakan status pesanan diimplementasikan langsung di Controller Laravel yang tightly coupled
 * dengan FormRequest, Session, Guard Auth, Eloquent/SQLite, Storage, dan Mail Facade sehingga
 * pengujian paling akurat melalui HTTP Integration Test dengan pola Arrange-Act-Assert (AAA)
 * dan isolasi Test Double.
 */
class Module4CustomerEightFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function createCategory(string $name = 'Single Origin', string $slug = 'single-origin'): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => $slug,
        ]);
    }

    private function createProduct(Category $category, array $overrides = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Arabica Gayo Wine',
            'slug' => 'arabica-gayo-wine-' . Str::lower(Str::random(6)),
            'price' => 85000,
            'sizes' => [
                ['size' => '100gr', 'price' => 45000],
                ['size' => '250gr', 'price' => 85000],
            ],
            'roast_level' => 'Medium',
            'altitude' => '1400 mdpl',
            'sensory_notes' => 'Grape, Dark Chocolate, Winey',
            'status' => 'AVAILABLE',
            'stock' => 20,
            'is_best_seller' => true,
        ], $overrides));
    }

    private function createOrder(array $overrides = []): Order
    {
        return Order::create(array_merge([
            'transaction_id' => 'KS9-' . fake()->unique()->numerify('######'),
            'first_name' => 'Uday',
            'last_name' => 'Wakid',
            'email' => 'uday.customer@example.com',
            'phone' => '081234567890',
            'shipping_address' => 'Ambil di Toko (Local Pickup)',
            'city' => 'Tuban',
            'postal_code' => '62311',
            'payment_method' => 'Transfer BCA',
            'subtotal' => 170000,
            'shipping_cost' => 0,
            'discount_amount' => 0,
            'total_paid' => 170000,
            'status' => 'Awaiting Payment',
            'courier' => 'pickup',
            'shipping_service' => 'pickup',
        ], $overrides));
    }

    // =========================================================================
    // FITUR 1: LOGIN (AuthController::login)
    // =========================================================================

    public function test_f1_login_valid_customer_redirects_to_dashboard(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'pelanggan@kopisembilan.com',
            'password' => Hash::make('KopiSembilan99!'),
            'role' => 'customer',
        ]);

        // Act
        $response = $this->post('/login', [
            'email' => 'pelanggan@kopisembilan.com',
            'password' => 'KopiSembilan99!',
            'remember' => '1',
        ]);

        // Assert
        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_f1_login_invalid_password_returns_validation_error(): void
    {
        // Arrange
        User::factory()->create([
            'email' => 'pelanggan2@kopisembilan.com',
            'password' => Hash::make('PasswordBenar1!'),
            'role' => 'customer',
        ]);

        // Act
        $response = $this->from('/login')->post('/login', [
            'email' => 'pelanggan2@kopisembilan.com',
            'password' => 'PasswordSalah9!',
        ]);

        // Assert
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_f1_login_five_failed_attempts_triggers_lockout(): void
    {
        // Arrange
        User::factory()->create([
            'email' => 'lockout@kopisembilan.com',
            'password' => Hash::make('Rahasia99!'),
            'role' => 'customer',
        ]);

        $response = null;

        // Act
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $response = $this->from('/login')->post('/login', [
                'email' => 'lockout@kopisembilan.com',
                'password' => 'SalahTerus!' . $attempt,
            ]);
        }

        // Assert
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $response->assertSessionHas('lockout_seconds');
        $this->assertGuest();
    }

    // =========================================================================
    // FITUR 2: REGISTER (AuthController::register)
    // =========================================================================

    public function test_f2_register_valid_payload_creates_customer_and_authenticates(): void
    {
        // Arrange
        $payload = [
            'name' => 'Uday Abdul Rozaq Wakid',
            'email' => 'uday.baru@kopisembilan.com',
            'password' => 'KopiTuban2026!',
            'password_confirmation' => 'KopiTuban2026!',
        ];

        // Act
        $response = $this->post('/register', $payload);

        // Assert
        $response->assertRedirect(route('customer.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'uday.baru@kopisembilan.com',
            'role' => 'customer',
        ]);
        $this->assertAuthenticated();
    }

    public function test_f2_register_duplicate_email_is_rejected(): void
    {
        // Arrange
        User::factory()->create([
            'email' => 'terdaftar@kopisembilan.com',
        ]);

        // Act
        $response = $this->from('/register')->post('/register', [
            'name' => 'Pengguna Duplikat',
            'email' => 'terdaftar@kopisembilan.com',
            'password' => 'PasswordValid123',
            'password_confirmation' => 'PasswordValid123',
        ]);

        // Assert
        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_f2_register_password_under_eight_chars_is_rejected(): void
    {
        // Arrange
        $payload = [
            'name' => 'User Sandi Pendek',
            'email' => 'pendek@kopisembilan.com',
            'password' => 'Kopi123',
            'password_confirmation' => 'Kopi123',
        ];

        // Act
        $response = $this->from('/register')->post('/register', $payload);

        // Assert
        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    // =========================================================================
    // FITUR 3: FORGOT PASSWORD (AuthController::sendResetLink & resetPassword)
    // =========================================================================

    public function test_f3_forgot_password_valid_email_stores_token_and_records_mail_spy(): void
    {
        // Arrange: Test Double Spy menangkap Mail::send raw view tanpa koneksi SMTP
        Mail::spy();
        $user = User::factory()->create([
            'email' => 'reset@kopisembilan.com',
            'name' => 'Pelanggan Reset',
        ]);

        // Act
        $response = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => $user->email,
        ]);

        // Assert
        $response->assertRedirect(route('password.request'));
        $response->assertSessionHas('status');
        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'reset@kopisembilan.com',
        ]);
        Mail::shouldHaveReceived('send')->once()->withArgs(function ($view, $data) {
            return $view === 'emails.forgot-password'
                && ($data['email'] ?? null) === 'reset@kopisembilan.com'
                && !empty($data['token']);
        });
    }

    public function test_f3_forgot_password_unregistered_email_returns_error(): void
    {
        // Arrange
        Mail::spy();

        // Act
        $response = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => 'tidakada@kopisembilan.com',
        ]);

        // Assert
        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => 'tidakada@kopisembilan.com',
        ]);
        Mail::shouldNotHaveReceived('send');
    }

    public function test_f3_reset_password_with_valid_token_updates_password_and_deletes_token(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'pulih@kopisembilan.com',
            'password' => Hash::make('PasswordLama123'),
        ]);
        $token = Str::random(60);
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => $token,
            'created_at' => now(),
        ]);

        // Act
        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'PasswordBaru2026!',
            'password_confirmation' => 'PasswordBaru2026!',
        ]);

        // Assert
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');
        $this->assertTrue(Hash::check('PasswordBaru2026!', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $user->email,
        ]);
    }

    // =========================================================================
    // FITUR 4: KATALOG DAN FILTER PRODUK (ProductController::index & storeReview)
    // =========================================================================

    public function test_f4_catalog_filters_by_category_search_weight_and_sort(): void
    {
        // Arrange
        $catSingle = $this->createCategory('Single Origin', 'single-origin');
        $catBlend = $this->createCategory('House Blend', 'house-blend');

        $gayoWine = $this->createProduct($catSingle, [
            'name' => 'Arabica Gayo Wine',
            'price' => 85000,
            'sizes' => [['size' => '250gr', 'price' => 85000]],
        ]);
        $gayoHoney = $this->createProduct($catSingle, [
            'name' => 'Arabica Gayo Honey',
            'price' => 95000,
            'sizes' => [['size' => '250gr', 'price' => 95000]],
        ]);
        $this->createProduct($catBlend, [
            'name' => 'Robusta House Blend',
            'price' => 55000,
            'sizes' => [['size' => '500gr', 'price' => 55000]],
        ]);

        // Act
        $response = $this->get(route('shop', [
            'category' => $catSingle->id,
            'search' => 'Gayo',
            'weight' => '250g',
            'sort' => 'price_asc',
        ]));

        // Assert
        $response->assertOk();
        $response->assertViewHas('products', function ($products) use ($gayoWine, $gayoHoney) {
            return $products->count() === 2
                && $products->first()->id === $gayoWine->id
                && $products->last()->id === $gayoHoney->id;
        });
        $response->assertDontSee('Robusta House Blend');
    }

    public function test_f4_catalog_search_nonexistent_keyword_returns_empty_collection(): void
    {
        // Arrange
        $cat = $this->createCategory('Single Origin', 'single-origin');
        $this->createProduct($cat, ['name' => 'Arabica Ijen']);

        // Act
        $response = $this->get(route('shop', [
            'search' => 'KopiTidakDitemukanXYZ',
        ]));

        // Assert
        $response->assertOk();
        $response->assertViewHas('products', fn ($products) => $products->isEmpty());
    }

    public function test_f4_product_review_accepts_valid_rating_and_rejects_invalid_rating(): void
    {
        // Arrange
        $cat = $this->createCategory();
        $product = $this->createProduct($cat, ['name' => 'Kopi Arjuna']);

        // Act (Positif: rating 1..5 diterima)
        $validResponse = $this->from(route('shop'))->post(route('product.review.store', $product->id), [
            'customer_name' => 'Uday Wakid',
            'rating' => 5,
            'comment' => 'Body seimbang dan aftertaste bersih.',
        ]);

        // Assert (Positif)
        $validResponse->assertSessionHas('review_success');
        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'customer_name' => 'Uday Wakid',
            'rating' => 5,
        ]);

        // Act (Negatif: rating > 5 ditolak)
        $invalidResponse = $this->from(route('shop'))->post(route('product.review.store', $product->id), [
            'customer_name' => 'Uday Wakid',
            'rating' => 6,
            'comment' => 'Rating melebihi batas maksimal 5.',
        ]);

        // Assert (Negatif)
        $invalidResponse->assertSessionHasErrors('rating');
        $this->assertDatabaseCount('reviews', 1);
    }

    // =========================================================================
    // FITUR 5: KERANJANG DAN CHECKOUT (Product, CartController & OrderController::process)
    // =========================================================================

    public function test_f5_product_saving_hook_normalizes_variant_prices_and_negative_stock(): void
    {
        // Arrange
        $cat = $this->createCategory();

        // Act: hook saving Product melakukan sanitasi stok negatif & harga varian terinflasi/pendek
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Flores Bajawa Normalisasi',
            'slug' => 'flores-bajawa-norm',
            'price' => 50,
            'sizes' => [
                ['size' => '250gr', 'price' => '85'],
                ['size' => '500gr', 'price' => '16000000'],
            ],
            'roast_level' => 'Medium',
            'altitude' => '',
            'sensory_notes' => '',
            'stock' => -5,
            'status' => 'AVAILABLE',
        ]);

        // Assert
        $this->assertSame(0, $product->stock);
        $this->assertSame('SOLD OUT', $product->status);
        $this->assertSame(85000.0, (float) $product->sizes[0]['price']);
        $this->assertSame(160000.0, (float) $product->sizes[1]['price']);
        $this->assertSame(85000.0, (float) $product->price);
        $this->assertSame('-', $product->altitude);
        $this->assertSame('-', $product->sensory_notes);
    }

    public function test_f5_add_to_cart_with_variant_persists_and_increments_same_variant(): void
    {
        // Arrange
        $user = User::factory()->create();
        $cat = $this->createCategory();
        $product = $this->createProduct($cat, [
            'name' => 'Temanggung Natural',
            'price' => 45000,
            'sizes' => [
                ['size' => '100gr', 'price' => 45000],
                ['size' => '250gr', 'price' => 95000],
            ],
        ]);

        // Act
        $this->actingAs($user)->postJson(route('cart.items.store'), [
            'product_id' => $product->id,
            'grind_size' => '250gr',
            'quantity' => 2,
        ])->assertOk();

        $secondResponse = $this->actingAs($user)->postJson(route('cart.items.store'), [
            'product_id' => $product->id,
            'grind_size' => '250gr',
            'quantity' => 1,
        ]);

        // Assert
        $secondResponse->assertOk();
        $cart = $secondResponse->json('cart');
        $this->assertCount(1, $cart);
        $this->assertSame('250gr', $cart[0]['grind_size']);
        $this->assertSame(3, $cart[0]['quantity']);
        $this->assertEquals(95000, $cart[0]['price']);
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'grind_size' => '250gr',
            'quantity' => 3,
        ]);
    }

    public function test_f5_add_to_cart_rejects_zero_quantity(): void
    {
        // Arrange
        $user = User::factory()->create();
        $cat = $this->createCategory();
        $product = $this->createProduct($cat);

        // Act
        $response = $this->actingAs($user)->postJson(route('cart.items.store'), [
            'product_id' => $product->id,
            'grind_size' => '250gr',
            'quantity' => 0,
        ]);

        // Assert
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('quantity');
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_f5_cart_update_changes_quantity_and_zero_removes_item(): void
    {
        // Arrange
        $user = User::factory()->create();
        $cat = $this->createCategory();
        $product = $this->createProduct($cat);

        $this->actingAs($user)->postJson(route('cart.items.store'), [
            'product_id' => $product->id,
            'grind_size' => '100gr',
            'quantity' => 1,
        ])->assertOk();

        // Act
        $updateResponse = $this->actingAs($user)->patchJson(route('cart.items.update'), [
            'product_id' => $product->id,
            'grind_size' => '100gr',
            'quantity' => 4,
        ]);
        $removeByZeroResponse = $this->actingAs($user)->patchJson(route('cart.items.update'), [
            'product_id' => $product->id,
            'grind_size' => '100gr',
            'quantity' => 0,
        ]);

        // Assert
        $updateResponse->assertOk();
        $this->assertSame(4, $updateResponse->json('cart.0.quantity'));
        $removeByZeroResponse->assertOk();
        $this->assertSame([], $removeByZeroResponse->json('cart'));
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_f5_cart_destroy_and_sync_manage_items_cleanly(): void
    {
        // Arrange
        $user = User::factory()->create();
        $cat = $this->createCategory();
        $p1 = $this->createProduct($cat, ['name' => 'Java Preanger']);
        $p2 = $this->createProduct($cat, ['name' => 'Bali Kintamani']);

        $this->actingAs($user)->postJson(route('cart.items.store'), [
            'product_id' => $p1->id,
            'grind_size' => '100gr',
            'quantity' => 1,
        ])->assertOk();
        $this->actingAs($user)->postJson(route('cart.items.store'), [
            'product_id' => $p2->id,
            'grind_size' => '250gr',
            'quantity' => 1,
        ])->assertOk();

        // Act
        $destroyResponse = $this->actingAs($user)->deleteJson(route('cart.items.destroy'), [
            'product_id' => $p1->id,
            'grind_size' => '100gr',
        ]);
        $syncResponse = $this->actingAs($user)->postJson(route('cart.sync'), [
            'cart' => [
                [
                    'id' => $p2->id,
                    'grind_size' => '100gr',
                    'quantity' => 2,
                ],
            ],
        ]);

        // Assert
        $destroyResponse->assertOk();
        $this->assertCount(1, $destroyResponse->json('cart'));
        $syncResponse->assertOk();
        $this->assertCount(1, $syncResponse->json('cart'));
        $this->assertSame($p2->id, $syncResponse->json('cart.0.id'));
        $this->assertSame('100gr', $syncResponse->json('cart.0.grind_size'));
        $this->assertSame(2, $syncResponse->json('cart.0.quantity'));
    }

    public function test_f5_checkout_pickup_with_coupon_creates_order_reduces_stock_and_uses_mail_fake_and_http_stub(): void
    {
        // Arrange: Test Double Fake (Mail) + Stub (Http cegah call ke WhatsApp gateway luar)
        Mail::fake();
        Http::fake();

        $cat = $this->createCategory();
        $product = $this->createProduct($cat, [
            'name' => 'Mandailing Reserve',
            'price' => 100000,
            'sizes' => [['size' => '250gr', 'price' => 100000]],
            'stock' => 10,
        ]);
        $coupon = Coupon::create([
            'code' => 'KOPI10',
            'type' => 'percent',
            'value' => 10,
            'minimum_subtotal' => 50000,
            'usage_limit' => 20,
            'used_count' => 0,
            'is_active' => true,
        ]);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => 2,
                'grind_size' => '250gr',
                'price' => 100000,
            ],
        ]);

        // Act
        $response = $this->post(route('order.process'), [
            'first_name' => 'Uday',
            'last_name' => 'Wakid',
            'email' => 'checkout@kopisembilan.com',
            'phone' => '081234567890',
            'payment' => 'Transfer BCA',
            'delivery_method' => 'pickup',
            'coupon_code' => 'KOPI10',
            'cart_data' => $cartData,
        ]);

        // Assert
        $order = Order::where('email', 'checkout@kopisembilan.com')->first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('order.payment', $order->uuid));
        $this->assertEquals(200000, $order->subtotal);
        $this->assertEquals(20000, $order->discount_amount);
        $this->assertEquals(0, $order->shipping_cost);
        $this->assertEquals(180000, $order->total_paid);
        $this->assertSame('Awaiting Payment', (string) $order->status);
        $this->assertSame(8, $product->fresh()->stock);
        $this->assertSame(1, $coupon->fresh()->used_count);
        Mail::assertSent(OrderCreated::class);
    }

    public function test_f5_checkout_rejects_invalid_phone_format_and_disabled_qris_payment(): void
    {
        // Arrange
        $invalidPayload = [
            'first_name' => 'Uday',
            'last_name' => 'Wakid',
            'email' => 'invalid.checkout@kopisembilan.com',
            'phone' => '12345',
            'payment' => 'QRIS',
            'delivery_method' => 'pickup',
            'cart_data' => '[]',
        ];

        // Act
        $response = $this->from(route('checkout'))->post(route('order.process'), $invalidPayload);

        // Assert
        $response->assertRedirect(route('checkout'));
        $response->assertSessionHasErrors(['phone', 'payment']);
        $this->assertDatabaseCount('orders', 0);
    }

    // =========================================================================
    // FITUR 6: PERHITUNGAN ONGKIR OTOMATIS (OrderController::searchAreas & calculateShipping)
    // =========================================================================

    public function test_f6_search_areas_handles_short_query_mock_mode_and_biteship_http_stub(): void
    {
        // Arrange: Test Double Stub untuk API pencarian wilayah Biteship
        config([
            'services.biteship.mock' => false,
            'services.biteship.api_key' => 'test-key',
            'services.biteship.base_url' => 'https://api.biteship.com/v1',
        ]);
        Http::fake([
            'https://api.biteship.com/v1/maps/areas*' => Http::response([
                'areas' => [
                    [
                        'id' => 'ID-JA-ML-KL',
                        'name' => 'Lowokwaru, Malang, Jawa Timur. 65141',
                        'postal_code' => '65141',
                    ],
                ],
            ], 200),
        ]);

        // Act (Kasus 1: query < 3 karakter mengembalikan areas kosong tanpa HTTP call)
        $shortResponse = $this->getJson('/api/biteship/search-areas?input=ab');

        // Assert (Kasus 1)
        $shortResponse->assertOk()
            ->assertJson([
                'success' => true,
                'areas' => [],
            ]);

        // Act (Kasus 2: mode mock mengembalikan area Tuban kode pos 62311)
        config(['services.biteship.mock' => true]);
        $mockResponse = $this->getJson('/api/biteship/search-areas?input=Tuban');

        // Assert (Kasus 2)
        $mockResponse->assertOk()
            ->assertJson([
                'success' => true,
            ]);
        $this->assertNotEmpty($mockResponse->json('areas'));
        $this->assertSame('62311', $mockResponse->json('areas.0.postal_code'));

        // Act (Kasus 3: mode API dengan Stub Http::fake)
        config(['services.biteship.mock' => false]);
        $stubResponse = $this->getJson('/api/biteship/search-areas?input=Malang');

        // Assert (Kasus 3)
        $stubResponse->assertOk()
            ->assertJson([
                'success' => true,
            ]);
        $this->assertSame('65141', $stubResponse->json('areas.0.postal_code'));
    }

    public function test_f6_calculate_shipping_computes_weight_via_biteship_http_stub_and_mock_mode(): void
    {
        // Arrange: Produk 250gr x 2 (500gr), kurir aktif JNE, dan Stub API tarif Biteship
        $cat = $this->createCategory();
        $product = $this->createProduct($cat, [
            'name' => 'Toraja Kalosi',
            'price' => 85000,
            'sizes' => [['size' => '250gr', 'price' => 85000]],
        ]);
        Courier::create([
            'code' => 'jne',
            'name' => 'JNE',
            'is_active' => true,
        ]);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'grind_size' => '250gr',
                'quantity' => 2,
                'price' => 85000,
            ],
        ]);

        config([
            'services.biteship.mock' => false,
            'services.biteship.api_key' => 'test-key',
            'services.biteship.base_url' => 'https://api.biteship.com/v1',
        ]);
        Http::fake([
            'https://api.biteship.com/v1/rates/couriers' => Http::response([
                'pricing' => [
                    [
                        'courier_code' => 'jne',
                        'courier_service_code' => 'reg',
                        'courier_service_name' => 'Reguler',
                        'price' => 18000,
                        'duration' => '2 - 3 days',
                    ],
                ],
            ], 200),
        ]);

        // Act (Kasus 1: mode API Biteship via Stub Http::fake)
        $stubResponse = $this->postJson('/api/shipping-cost', [
            'destination_postal_code' => '65141',
            'cart_data' => $cartData,
        ]);

        // Assert (Kasus 1)
        $stubResponse->assertOk()
            ->assertJson(['success' => true]);
        $this->assertSame('jne', $stubResponse->json('rates.0.courier'));
        $this->assertSame('reg', $stubResponse->json('rates.0.service'));
        $this->assertEquals(18000, $stubResponse->json('rates.0.cost'));
        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.biteship.com/v1/rates/couriers'
                && ($request['destination_postal_code'] ?? null) === 65141
                && ($request['items'][0]['weight'] ?? null) === 250
                && ($request['items'][0]['quantity'] ?? null) === 2;
        });

        // Act (Kasus 2: mode mock)
        config(['services.biteship.mock' => true]);
        $mockResponse = $this->postJson('/api/shipping-cost', [
            'destination_postal_code' => '65141',
            'cart_data' => $cartData,
        ]);

        // Assert (Kasus 2)
        $mockResponse->assertOk()
            ->assertJson(['success' => true]);
        $this->assertNotEmpty($mockResponse->json('rates'));
        $this->assertSame('jne', $mockResponse->json('rates.0.courier'));
    }

    public function test_f6_calculate_shipping_handles_missing_postal_code_and_no_courier_error_40001010(): void
    {
        // Arrange
        $cat = $this->createCategory();
        $product = $this->createProduct($cat);
        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'grind_size' => '250gr',
                'quantity' => 1,
                'price' => 85000,
            ],
        ]);
        config([
            'services.biteship.mock' => false,
            'services.biteship.api_key' => 'test-key',
            'services.biteship.base_url' => 'https://api.biteship.com/v1',
        ]);
        Http::fake([
            'https://api.biteship.com/v1/rates/couriers' => Http::response([
                'success' => false,
                'code' => 40001010,
                'error' => 'No courier available',
            ], 400),
        ]);

        // Act (Kasus 1: kode pos tujuan kosong)
        $missingPostalResponse = $this->postJson('/api/shipping-cost', [
            'destination_postal_code' => '',
            'biteship_area_id' => '',
            'cart_data' => $cartData,
        ]);

        // Assert (Kasus 1)
        $missingPostalResponse->assertOk()
            ->assertJson(['success' => false]);
        $this->assertStringContainsString('Kode pos tujuan belum diisi', (string) $missingPostalResponse->json('message'));

        // Act (Kasus 2: Biteship mengembalikan kode error 40001010)
        $noCourierResponse = $this->postJson('/api/shipping-cost', [
            'destination_postal_code' => '99999',
            'cart_data' => $cartData,
        ]);

        // Assert (Kasus 2)
        $noCourierResponse->assertOk()
            ->assertJson([
                'success' => false,
                'code' => 40001010,
            ]);
        $this->assertStringContainsString('Tidak ada kurir yang tersedia', (string) $noCourierResponse->json('message'));
    }

    // =========================================================================
    // FITUR 7: UNGGAH BUKTI PEMBAYARAN (OrderController::payment & uploadPaymentProof)
    // =========================================================================

    public function test_f7_upload_valid_payment_proof_uses_storage_fake_and_mail_fake(): void
    {
        // Arrange: Test Double Fake untuk disk public & Mail Facade
        Storage::fake('public');
        Mail::fake();
        $order = $this->createOrder(['status' => 'Awaiting Payment']);

        // Act
        $paymentPageResponse = $this->get(route('order.payment', $order->uuid));
        $uploadResponse = $this->from(route('order.payment', $order->uuid))
            ->post(route('order.payment.proof', $order->uuid), [
                'payment_proof' => UploadedFile::fake()->image('bukti_bca.png', 400, 400)->size(200),
            ]);

        // Assert
        $paymentPageResponse->assertOk();
        $uploadResponse->assertRedirect(route('order.payment', $order->uuid));
        $uploadResponse->assertSessionHas('payment_proof_success', true);
        $freshOrder = $order->fresh();
        $this->assertSame('Awaiting Verification', (string) $freshOrder->status);
        $this->assertNotNull($freshOrder->payment_proof_path);
        Storage::disk('public')->assertExists($freshOrder->payment_proof_path);
        Mail::assertSent(OrderStatusChanged::class);
    }

    public function test_f7_upload_payment_proof_rejects_invalid_mime_and_processed_order(): void
    {
        // Arrange
        Storage::fake('public');
        Mail::fake();
        $awaitingOrder = $this->createOrder(['status' => 'Awaiting Payment']);
        $paidOrder = $this->createOrder([
            'status' => 'Paid',
            'email' => 'paid@kopisembilan.com',
        ]);

        // Act (Kasus 1: MIME tidak valid .txt ditolak)
        $badMimeResponse = $this->from(route('order.payment', $awaitingOrder->uuid))
            ->post(route('order.payment.proof', $awaitingOrder->uuid), [
                'payment_proof' => UploadedFile::fake()->create('fake.txt', 50, 'text/plain'),
            ]);

        // Assert (Kasus 1)
        $badMimeResponse->assertRedirect(route('order.payment', $awaitingOrder->uuid));
        $badMimeResponse->assertSessionHasErrors('payment_proof');
        $this->assertNull($awaitingOrder->fresh()->payment_proof_path);

        // Act (Kasus 2: Order sudah berstatus Paid tidak boleh ganti bukti bayar)
        $paidOrderResponse = $this->from(route('order.payment', $paidOrder->uuid))
            ->post(route('order.payment.proof', $paidOrder->uuid), [
                'payment_proof' => UploadedFile::fake()->image('bukti_telat.png', 300, 300)->size(120),
            ]);

        // Assert (Kasus 2)
        $paidOrderResponse->assertRedirect(route('order.payment', $paidOrder->uuid));
        $paidOrderResponse->assertSessionHasErrors('payment_proof');
        $this->assertNull($paidOrder->fresh()->payment_proof_path);
    }

    // =========================================================================
    // FITUR 8: PELACAKAN STATUS PESANAN (OrderController::findOrder, tracking, statusJson, confirmDelivery & downloadInvoice)
    // =========================================================================

    public function test_f8_tracking_lookup_matches_email_or_normalized_phone_and_rejects_mismatch(): void
    {
        // Arrange
        $order = $this->createOrder([
            'transaction_id' => 'KS9-880011',
            'email' => 'lacak@kopisembilan.com',
            'phone' => '081299887766',
        ]);

        // Act
        $formResponse = $this->get(route('order.tracking.form'));
        $phoneLookupResponse = $this->post(route('order.tracking.search'), [
            'transaction_id' => 'ks9-880011',
            'email_or_phone' => '6281299887766',
        ]);
        $emailLookupResponse = $this->post(route('order.tracking.search'), [
            'transaction_id' => 'KS9-880011',
            'email_or_phone' => 'lacak@kopisembilan.com',
        ]);
        $mismatchResponse = $this->from(route('order.tracking.form'))->post(route('order.tracking.search'), [
            'transaction_id' => 'KS9-880011',
            'email_or_phone' => 'salah@kopisembilan.com',
        ]);

        // Assert
        $formResponse->assertOk();
        $phoneLookupResponse->assertRedirect(route('order.tracking', $order->uuid));
        $emailLookupResponse->assertRedirect(route('order.tracking', $order->uuid));
        $mismatchResponse->assertRedirect(route('order.tracking.form'));
        $mismatchResponse->assertSessionHasErrors('tracking_error');
    }

    public function test_f8_tracking_page_syncs_biteship_history_via_http_stub_and_skips_pickup(): void
    {
        // Arrange: Test Double Stub untuk API tracking Biteship
        config([
            'services.biteship.mock' => false,
            'services.biteship.api_key' => 'test-key',
            'services.biteship.base_url' => 'https://api.biteship.com/v1',
        ]);
        Http::fake([
            'https://api.biteship.com/v1/trackings/WYB-TKS-999/couriers/jne' => Http::response([
                'history' => [
                    [
                        'updated_at' => '2026-12-20T10:00:00+07:00',
                        'status' => 'picked',
                        'note' => 'Paket dijemput kurir Tuban',
                    ],
                    [
                        'updated_at' => '2026-12-21T08:30:00+07:00',
                        'status' => 'dropping_off',
                        'note' => 'Paket menuju alamat tujuan',
                    ],
                ],
            ], 200),
        ]);

        $shippedOrder = $this->createOrder([
            'transaction_id' => 'KS9-TRK001',
            'courier' => 'JNE',
            'shipping_service' => 'REG',
            'shipping_address' => 'Jl. Basuki Rahmat No. 9, Tuban',
            'tracking_number' => 'WYB-TKS-999',
            'status' => 'Shipped',
        ]);
        $pickupOrder = $this->createOrder([
            'transaction_id' => 'KS9-PCK001',
            'courier' => 'pickup',
            'shipping_service' => 'pickup',
            'shipping_address' => 'Ambil di Toko (Local Pickup)',
            'tracking_number' => null,
            'status' => 'Packing',
        ]);

        // Act
        $trackingResponse = $this->get(route('order.tracking', $shippedOrder->uuid) . '?refresh=1');
        $pickupResponse = $this->get(route('order.tracking', $pickupOrder->uuid) . '?refresh=1');

        // Assert
        $trackingResponse->assertOk()->assertSee('KS9-TRK001');
        $freshShipped = $shippedOrder->fresh();
        $this->assertCount(2, $freshShipped->tracking_events);
        $this->assertNotNull($freshShipped->tracking_synced_at);

        $pickupResponse->assertOk()->assertSee('KS9-PCK001');
        $this->assertNull($pickupOrder->fresh()->tracking_events);
        Http::assertSentCount(1);
    }

    public function test_f8_status_json_maps_five_stages_and_confirm_delivery_transitions_shipped_to_delivered(): void
    {
        // Arrange: Mail::fake mencegah kirim email sungguhan dari hook Order::updated
        Mail::fake();
        $shippedOrder = $this->createOrder([
            'transaction_id' => 'KS9-SHP001',
            'status' => 'Shipped',
            'courier' => 'JNE',
            'shipping_address' => 'Jl. Veteran Tuban',
        ]);
        $paidOrder = $this->createOrder([
            'transaction_id' => 'KS9-PID001',
            'status' => 'Paid',
        ]);

        // Act (Tahap 1: Cek mapping JSON 5 tahap & 404 untuk UUID tidak dikenal)
        $paidJson = $this->getJson(route('order.status.json', $paidOrder->uuid));
        $shippedJson = $this->getJson(route('order.status.json', $shippedOrder->uuid));
        $notFoundJson = $this->getJson(route('order.status.json', '00000000-0000-0000-0000-000000000000'));

        // Assert (Tahap 1)
        $paidJson->assertOk()->assertJson([
            'status' => 'Paid',
            'current_idx' => 1,
            'is_completed' => false,
        ]);
        $shippedJson->assertOk()->assertJson([
            'status' => 'Shipped',
            'current_idx' => 3,
            'is_completed' => false,
        ]);
        $notFoundJson->assertNotFound();

        // Act (Tahap 2: Konfirmasi terima pesanan Shipped -> Delivered)
        $confirmOk = $this->from(route('order.tracking', $shippedOrder->uuid))
            ->post(route('order.confirm_delivery', $shippedOrder->uuid));

        // Assert (Tahap 2 — periksa session confirmOk sebelum request berikutnya)
        $confirmOk->assertRedirect(route('order.tracking', $shippedOrder->uuid));
        $confirmOk->assertSessionHas('confirm_success');
        $this->assertSame('Delivered', (string) $shippedOrder->fresh()->status);
        Mail::assertSent(OrderStatusChanged::class);

        $deliveredJson = $this->getJson(route('order.status.json', $shippedOrder->uuid));
        $deliveredJson->assertOk()->assertJson([
            'status' => 'Delivered',
            'current_idx' => 4,
            'is_completed' => true,
        ]);

        // Act & Assert (Tahap 3: Tolak konfirmasi terima pada pesanan non-Shipped)
        $confirmRejected = $this->from(route('order.tracking', $paidOrder->uuid))
            ->post(route('order.confirm_delivery', $paidOrder->uuid));
        $confirmRejected->assertRedirect(route('order.tracking', $paidOrder->uuid));
        $confirmRejected->assertSessionHasErrors('error');
        $this->assertSame('Paid', (string) $paidOrder->fresh()->status);
    }

    public function test_f8_download_invoice_returns_html_preview_and_pdf_attachment(): void
    {
        // Arrange
        $cat = $this->createCategory();
        $product = $this->createProduct($cat, ['name' => 'Gayo Natural Invoice']);
        $order = $this->createOrder([
            'transaction_id' => 'KS9-INV001',
            'subtotal' => 85000,
            'total_paid' => 85000,
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'grind_size' => '250gr',
            'quantity' => 1,
            'price' => 85000,
        ]);

        // Act
        $htmlResponse = $this->get(route('order.invoice.download', $order->uuid) . '?view=1');
        $pdfResponse = $this->get(route('order.invoice.download', $order->uuid));

        // Assert
        $htmlResponse->assertOk()
            ->assertSee('KS9-INV001')
            ->assertSee('Toko Kopi Sembilan');
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringContainsString('invoice-ks9-inv001.pdf', (string) $pdfResponse->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF', (string) $pdfResponse->getContent());
    }
}
