<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HighPriorityFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_upload_payment_proof_and_order_awaits_verification(): void
    {
        Storage::fake('public');
        $order = $this->createOrder();

        $response = $this->from(route('order.tracking', $order->uuid))
            ->post(route('order.payment.proof', $order->uuid), [
                'payment_proof' => UploadedFile::fake()->create('transfer.pdf', 128, 'application/pdf'),
            ]);

        $response->assertRedirect(route('order.tracking', $order->uuid));
        $order->refresh();
        $this->assertSame('Awaiting Verification', (string) $order->status);
        $this->assertNotNull($order->payment_proof_uploaded_at);
        Storage::disk('public')->assertExists($order->payment_proof_path);
    }

    public function test_processed_order_cannot_replace_payment_proof(): void
    {
        Storage::fake('public');
        $order = $this->createOrder(['status' => 'Paid']);

        $response = $this->from(route('order.payment', $order->uuid))
            ->post(route('order.payment.proof', $order->uuid), [
                'payment_proof' => UploadedFile::fake()->create('transfer.pdf', 128, 'application/pdf'),
            ]);

        $response->assertRedirect(route('order.payment', $order->uuid));
        $response->assertSessionHasErrors('payment_proof');
        $this->assertNull($order->fresh()->payment_proof_path);
    }

    public function test_invoice_endpoint_downloads_a_pdf(): void
    {
        $order = $this->createOrder();
        $order->items()->create([
            'product_name' => 'ARJUNA',
            'grind_size' => '250gr',
            'quantity' => 2,
            'price' => 75000,
        ]);

        $response = $this->get(route('order.invoice.download', $order->uuid));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $response->assertDownload('invoice-' . strtolower($order->transaction_id) . '.pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_admin_can_view_uploaded_payment_proof_but_customer_cannot(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('payment-proofs/proof.pdf', '%PDF-1.4 proof');
        $order = $this->createOrder(['payment_proof_path' => 'payment-proofs/proof.pdf']);

        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)
            ->get(route('admin.order.payment-proof', $order))
            ->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.order.payment-proof', $order))
            ->assertOk();
    }

    public function test_high_risk_auth_posts_have_five_per_minute_throttle(): void
    {
        foreach (['login', 'register', 'forgot-password'] as $uri) {
            $route = collect(Route::getRoutes()->getRoutes())->first(
                fn ($route) => $route->uri() === $uri && in_array('POST', $route->methods(), true)
            );

            $this->assertNotNull($route, 'POST /' . $uri . ' route was not found.');
            $this->assertContains('throttle:5,1', $route->gatherMiddleware(), 'POST /' . $uri . ' is not rate limited.');
        }
    }

    private function createOrder(array $overrides = []): Order
    {
        return Order::create(array_merge([
            'transaction_id' => 'KS9-' . fake()->unique()->numerify('######'),
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'shipping_address' => 'Jl. Kopi No. 9',
            'city' => 'Tuban',
            'postal_code' => '62311',
            'payment_method' => 'Bank Transfer',
            'subtotal' => 150000,
            'shipping_cost' => 10000,
            'total_paid' => 160000,
            'status' => 'Awaiting Payment',
        ], $overrides));
    }
}
