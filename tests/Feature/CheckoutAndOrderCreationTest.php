<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutAndOrderCreationTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Single Origin',
            'slug' => 'single-origin',
        ]);
    }

    private function createTestProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $this->category->id,
            'name' => 'Arabica Gayo',
            'slug' => 'arabica-gayo-' . fake()->unique()->numerify('#####'),
            'price' => 75000,
            'stock' => 20,
            'status' => 'AVAILABLE',
            'roast_level' => 'Medium',
            'altitude' => '1200m',
            'sensory_notes' => 'Fruity, Chocolate',
        ], $overrides));
    }

    public function test_user_can_checkout_order_with_pickup_delivery_method(): void
    {
        $product = $this->createTestProduct([
            'name' => 'Arabica Gayo',
            'price' => 75000,
            'stock' => 20,
        ]);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => 2,
                'grind_size' => '250gr',
                'price' => 75000,
            ]
        ]);

        $response = $this->post(route('order.process'), [
            'first_name' => 'Ahmad',
            'last_name' => 'Dhani',
            'email' => 'ahmad@example.com',
            'phone' => '081234567890',
            'payment' => 'Bank Transfer',
            'delivery_method' => 'pickup',
            'cart_data' => $cartData,
        ]);

        $order = Order::where('email', 'ahmad@example.com')->first();

        $this->assertNotNull($order);
        $response->assertRedirect(route('order.payment', $order->uuid));
        $this->assertSame('Awaiting Payment', (string) $order->status);
        $this->assertEquals(150000, $order->subtotal);
        $this->assertEquals(0, $order->shipping_cost);
        $this->assertEquals(150000, $order->total_paid);
        $this->assertCount(1, $order->items);
    }

    public function test_variant_price_calculation_uses_sizes_json_when_present(): void
    {
        $product = $this->createTestProduct([
            'name' => 'Robusta Dampit',
            'price' => 50000,
            'sizes' => [
                ['size' => '250gr', 'price' => 85000],
                ['size' => '500gr', 'price' => 160000],
            ],
            'stock' => 15,
        ]);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => 2,
                'grind_size' => '250gr',
            ]
        ]);

        $response = $this->post(route('order.process'), [
            'first_name' => 'Siti',
            'last_name' => 'Aminah',
            'email' => 'siti@example.com',
            'phone' => '081298765432',
            'payment' => 'Transfer BCA',
            'delivery_method' => 'pickup',
            'cart_data' => $cartData,
        ]);

        $order = Order::where('email', 'siti@example.com')->first();

        $this->assertNotNull($order);
        $response->assertRedirect(route('order.payment', $order->uuid));
        $this->assertEquals(170000, $order->subtotal); // 85000 * 2
        $this->assertEquals(85000, $order->items->first()->price);
    }

    public function test_coupon_discount_application_deducts_subtotal_and_increments_used_count(): void
    {
        $product = $this->createTestProduct([
            'name' => 'House Blend',
            'price' => 100000,
            'stock' => 10,
        ]);

        $coupon = Coupon::create([
            'code' => 'PROMO20',
            'type' => 'percent',
            'value' => 20,
            'minimum_subtotal' => 50000,
            'usage_limit' => 100,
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
            ]
        ]);

        $response = $this->post(route('order.process'), [
            'first_name' => 'Budi',
            'last_name' => 'Utomo',
            'email' => 'budi.utomo@example.com',
            'phone' => '081311223344',
            'payment' => 'QRIS',
            'delivery_method' => 'pickup',
            'coupon_code' => 'PROMO20',
            'cart_data' => $cartData,
        ]);

        $order = Order::where('email', 'budi.utomo@example.com')->first();

        $this->assertNotNull($order);
        $response->assertRedirect(route('order.payment', $order->uuid));
        $this->assertEquals(200000, $order->subtotal);
        $this->assertEquals(40000, $order->discount_amount); // 20% of 200000
        $this->assertEquals(160000, $order->total_paid);
        $this->assertEquals('PROMO20', $order->coupon_code);
        $this->assertEquals(1, $coupon->fresh()->used_count);
    }

    public function test_checkout_fails_with_invalid_coupon_code(): void
    {
        $product = $this->createTestProduct([
            'name' => 'House Blend',
            'price' => 100000,
            'stock' => 10,
        ]);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => 1,
                'grind_size' => '250gr',
                'price' => 100000,
            ]
        ]);

        $response = $this->from(route('order.process'))->post(route('order.process'), [
            'first_name' => 'Dewi',
            'last_name' => 'Lestari',
            'email' => 'dewi@example.com',
            'phone' => '081344556677',
            'payment' => 'Bank Transfer',
            'delivery_method' => 'pickup',
            'coupon_code' => 'INVALIDCODE',
            'cart_data' => $cartData,
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('error');
        $this->assertDatabaseMissing('orders', ['email' => 'dewi@example.com']);
    }

    public function test_initial_order_status_is_assigned_to_awaiting_payment(): void
    {
        $product = $this->createTestProduct([
            'name' => 'Single Origin Flores',
            'price' => 90000,
            'stock' => 5,
        ]);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => 1,
                'grind_size' => '250gr',
                'price' => 90000,
            ]
        ]);

        $this->post(route('order.process'), [
            'first_name' => 'Eko',
            'last_name' => 'Prasetyo',
            'email' => 'eko@example.com',
            'phone' => '081566778899',
            'payment' => 'Bank Transfer',
            'delivery_method' => 'pickup',
            'cart_data' => $cartData,
        ]);

        $order = Order::where('email', 'eko@example.com')->first();
        $this->assertSame('Awaiting Payment', (string) $order->status);
    }

    public function test_checkout_fails_with_validation_errors_when_required_fields_missing(): void
    {
        $response = $this->post(route('order.process'), []);

        $response->assertSessionHasErrors([
            'first_name',
            'last_name',
            'email',
            'phone',
            'payment',
            'delivery_method',
        ]);
    }

    public function test_checkout_fails_when_phone_number_format_is_invalid(): void
    {
        $response = $this->post(route('order.process'), [
            'first_name' => 'Fajar',
            'last_name' => 'Nugraha',
            'email' => 'fajar@example.com',
            'phone' => '12345',
            'payment' => 'Bank Transfer',
            'delivery_method' => 'pickup',
        ]);

        $response->assertSessionHasErrors('phone');
    }

    public function test_checkout_fails_when_cart_is_empty(): void
    {
        $response = $this->post(route('order.process'), [
            'first_name' => 'Gilang',
            'last_name' => 'Ramadhan',
            'email' => 'gilang@example.com',
            'phone' => '081299887766',
            'payment' => 'Bank Transfer',
            'delivery_method' => 'pickup',
            'cart_data' => json_encode([]),
        ]);

        $response->assertSessionHasErrors('cart_data');
    }
}
