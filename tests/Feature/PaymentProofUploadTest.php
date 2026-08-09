<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentProofUploadTest extends TestCase
{
    use RefreshDatabase;

    private function createOrder(array $overrides = []): Order
    {
        return Order::create(array_merge([
            'transaction_id' => 'KS9-' . fake()->unique()->numerify('######'),
            'first_name' => 'Lani',
            'last_name' => 'Wijaya',
            'email' => 'lani@example.com',
            'phone' => '081277889900',
            'shipping_address' => 'Jl. Pemuda No. 10',
            'city' => 'Tuban',
            'postal_code' => '62311',
            'payment_method' => 'Bank Transfer',
            'subtotal' => 120000,
            'shipping_cost' => 10000,
            'total_paid' => 130000,
            'status' => 'Awaiting Payment',
        ], $overrides));
    }

    public function test_payment_proof_upload_rejects_disallowed_file_types(): void
    {
        Storage::fake('public');
        $order = $this->createOrder();

        $response = $this->from(route('order.payment', $order->uuid))
            ->post(route('order.payment.proof', $order->uuid), [
                'payment_proof' => UploadedFile::fake()->create('notes.txt', 100, 'text/plain'),
            ]);

        $response->assertRedirect(route('order.payment', $order->uuid));
        $response->assertSessionHasErrors('payment_proof');
        $this->assertNull($order->fresh()->payment_proof_path);
    }

    public function test_payment_proof_upload_enforces_two_megabyte_size_limit(): void
    {
        Storage::fake('public');
        $order = $this->createOrder();

        // 3000 KB > 2048 KB limit
        $response = $this->from(route('order.payment', $order->uuid))
            ->post(route('order.payment.proof', $order->uuid), [
                'payment_proof' => UploadedFile::fake()->create('heavy_proof.pdf', 3000, 'application/pdf'),
            ]);

        $response->assertRedirect(route('order.payment', $order->uuid));
        $response->assertSessionHasErrors('payment_proof');
        $this->assertNull($order->fresh()->payment_proof_path);
    }

    public function test_payment_proof_upload_accepts_valid_image_or_pdf_under_two_megabytes(): void
    {
        Storage::fake('public');
        $order = $this->createOrder();

        $response = $this->from(route('order.tracking', $order->uuid))
            ->post(route('order.payment.proof', $order->uuid), [
                'payment_proof' => UploadedFile::fake()->image('receipt.jpg', 500, 500)->size(500),
            ]);

        $response->assertRedirect(route('order.tracking', $order->uuid));
        $response->assertSessionHasNoErrors();
        $this->assertNotNull($order->fresh()->payment_proof_path);
    }

    public function test_payment_proof_upload_generates_random_uuid_filename_and_stores_in_correct_directory(): void
    {
        Storage::fake('public');
        $order = $this->createOrder();

        $response = $this->from(route('order.tracking', $order->uuid))
            ->post(route('order.payment.proof', $order->uuid), [
                'payment_proof' => UploadedFile::fake()->create('my_payment.pdf', 250, 'application/pdf'),
            ]);

        $response->assertRedirect(route('order.tracking', $order->uuid));

        $order->refresh();
        $path = $order->payment_proof_path;

        $this->assertStringStartsWith('payment-proofs/', $path);
        // Regex matches UUID v4 pattern: payment-proofs/8ece6116-938b-4e78-8c72-ee26a2e321c1.pdf
        $this->assertMatchesRegularExpression('/^payment-proofs\/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\.pdf$/', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_payment_proof_upload_updates_order_status_to_awaiting_verification(): void
    {
        Storage::fake('public');
        $order = $this->createOrder(['status' => 'Awaiting Payment']);

        $response = $this->from(route('order.tracking', $order->uuid))
            ->post(route('order.payment.proof', $order->uuid), [
                'payment_proof' => UploadedFile::fake()->create('transfer.jpg', 150, 'image/jpeg'),
            ]);

        $order->refresh();
        $this->assertSame('Awaiting Verification', (string) $order->status);
        $this->assertNotNull($order->payment_proof_uploaded_at);
    }
}
