<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockManagementTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Single Origin',
            'slug' => 'single-origin-stock',
        ]);
    }

    private function createProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $this->category->id,
            'name' => 'Java Preanger',
            'slug' => 'java-preanger-' . fake()->unique()->numerify('#####'),
            'price' => 80000,
            'stock' => 10,
            'status' => 'AVAILABLE',
            'roast_level' => 'Medium',
            'altitude' => '1400m',
            'sensory_notes' => 'Caramel, Nutty',
        ], $overrides));
    }

    public function test_product_stock_is_decremented_upon_order_placement(): void
    {
        $product = $this->createProduct(['stock' => 10, 'status' => 'AVAILABLE']);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => 3,
                'grind_size' => '250gr',
                'price' => 80000,
            ]
        ]);

        $response = $this->post(route('order.process'), [
            'first_name' => 'Hendra',
            'last_name' => 'Kusuma',
            'email' => 'hendra@example.com',
            'phone' => '081233445566',
            'payment' => 'Bank Transfer',
            'delivery_method' => 'pickup',
            'cart_data' => $cartData,
        ]);

        $order = Order::where('email', 'hendra@example.com')->first();

        $this->assertNotNull($order);
        $response->assertRedirect(route('order.payment', $order->uuid));
        $this->assertEquals(7, $product->fresh()->stock);
        $this->assertEquals('AVAILABLE', $product->fresh()->status);
    }

    public function test_product_status_automatically_changes_to_sold_out_when_stock_reaches_zero(): void
    {
        $product = $this->createProduct(['stock' => 4, 'status' => 'AVAILABLE']);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => 4,
                'grind_size' => '250gr',
                'price' => 80000,
            ]
        ]);

        $response = $this->post(route('order.process'), [
            'first_name' => 'Irfan',
            'last_name' => 'Bachdim',
            'email' => 'irfan@example.com',
            'phone' => '081244556677',
            'payment' => 'Transfer BCA',
            'delivery_method' => 'pickup',
            'cart_data' => $cartData,
        ]);

        $order = Order::where('email', 'irfan@example.com')->first();

        $this->assertNotNull($order);
        $response->assertRedirect(route('order.payment', $order->uuid));
        $this->assertEquals(0, $product->fresh()->stock);
        $this->assertEquals('SOLD OUT', $product->fresh()->status);
    }

    public function test_checkout_prevents_overselling_when_requested_quantity_exceeds_available_stock(): void
    {
        $product = $this->createProduct(['stock' => 2, 'status' => 'AVAILABLE']);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => 5,
                'grind_size' => '250gr',
                'price' => 80000,
            ]
        ]);

        $response = $this->from(route('order.process'))->post(route('order.process'), [
            'first_name' => 'Joko',
            'last_name' => 'Widodo',
            'email' => 'joko@example.com',
            'phone' => '081255667788',
            'payment' => 'Bank Transfer',
            'delivery_method' => 'pickup',
            'cart_data' => $cartData,
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('error');
        $this->assertDatabaseMissing('orders', ['email' => 'joko@example.com']);
        $this->assertEquals(2, $product->fresh()->stock);
        $this->assertEquals('AVAILABLE', $product->fresh()->status);
    }

    public function test_checkout_prevents_purchasing_sold_out_product(): void
    {
        $product = $this->createProduct(['stock' => 0, 'status' => 'SOLD OUT']);

        $cartData = json_encode([
            [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => 1,
                'grind_size' => '250gr',
                'price' => 80000,
            ]
        ]);

        $response = $this->from(route('order.process'))->post(route('order.process'), [
            'first_name' => 'Kiki',
            'last_name' => 'Amalia',
            'email' => 'kiki@example.com',
            'phone' => '081266778899',
            'payment' => 'Bank Transfer',
            'delivery_method' => 'pickup',
            'cart_data' => $cartData,
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('error');
        $this->assertDatabaseMissing('orders', ['email' => 'kiki@example.com']);
        $this->assertEquals(0, $product->fresh()->stock);
        $this->assertEquals('SOLD OUT', $product->fresh()->status);
    }
}
