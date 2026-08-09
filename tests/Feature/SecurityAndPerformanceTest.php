<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_proof_upload_validation_rejects_files_over_2mb(): void
    {
        Storage::fake('public');
        $order = Order::create([
            'transaction_id' => 'KS9-999999',
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '08123456789',
            'shipping_address' => 'Test Address',
            'city' => 'Tuban',
            'postal_code' => '62311',
            'payment_method' => 'Bank Transfer',
            'subtotal' => 100000,
            'shipping_cost' => 10000,
            'total_paid' => 110000,
            'status' => 'Awaiting Payment',
        ]);

        // 2049KB file (over 2MB)
        $oversizedFile = UploadedFile::fake()->create('large_proof.pdf', 2049, 'application/pdf');

        $response = $this->post(route('order.payment.proof', $order->uuid), [
            'payment_proof' => $oversizedFile,
        ]);

        $response->assertSessionHasErrors('payment_proof');
    }

    public function test_payment_proof_upload_uses_uuid_filename(): void
    {
        Storage::fake('public');
        $order = Order::create([
            'transaction_id' => 'KS9-888888',
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '08123456789',
            'shipping_address' => 'Test Address',
            'city' => 'Tuban',
            'postal_code' => '62311',
            'payment_method' => 'Bank Transfer',
            'subtotal' => 100000,
            'shipping_cost' => 10000,
            'total_paid' => 110000,
            'status' => 'Awaiting Payment',
        ]);

        // Valid file under 2MB (500KB)
        $validFile = UploadedFile::fake()->create('my_payment.png', 500, 'image/png');

        $response = $this->post(route('order.payment.proof', $order->uuid), [
            'payment_proof' => $validFile,
        ]);

        $order->refresh();
        $this->assertNotNull($order->payment_proof_path);

        $filename = basename($order->payment_proof_path);
        // Assert filename format matches UUIDv4 string + .png extension
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\.png$/i',
            $filename
        );
        Storage::disk('public')->assertExists($order->payment_proof_path);
    }

    public function test_coupon_validation_route_has_throttle_middleware(): void
    {
        $route = collect(Route::getRoutes()->getRoutes())->first(
            fn ($route) => $route->uri() === 'api/validate-coupon' && in_array('POST', $route->methods(), true)
        );

        $this->assertNotNull($route, 'POST /api/validate-coupon route was not found.');
        $this->assertContains('throttle:10,1', $route->gatherMiddleware(), 'POST /api/validate-coupon is not rate limited.');
    }

    public function test_login_route_has_throttle_middleware(): void
    {
        $route = collect(Route::getRoutes()->getRoutes())->first(
            fn ($route) => $route->uri() === 'login' && in_array('POST', $route->methods(), true)
        );

        $this->assertNotNull($route, 'POST /login route was not found.');
        $this->assertContains('throttle:5,1', $route->gatherMiddleware(), 'POST /login is not rate limited.');
    }

    public function test_routes_do_not_contain_closures(): void
    {
        foreach (Route::getRoutes()->getRoutes() as $route) {
            if ($route->uri() === 'up' || $route->uri() === 'storage/{path}') {
                continue;
            }
            $action = $route->getAction();
            if (isset($action['uses']) && $action['uses'] instanceof \Closure) {
                $this->fail('Route ' . $route->uri() . ' uses a Closure which prevents route caching.');
            }
        }
        $this->assertTrue(true);
    }
}
