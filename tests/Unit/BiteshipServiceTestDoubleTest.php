<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Services\BiteshipService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Mockery;
use Tests\TestCase;

class BiteshipServiceTestDoubleTest extends TestCase
{
    public function test_local_pickup_order_skips_biteship_api_and_does_not_save_order(): void
    {
        // Arrange
        Http::fake(); // Stub: cegah koneksi HTTP keluar yang tidak semestinya terjadi
        /** @var Order&\Mockery\MockInterface $order */
        $order = Mockery::mock(Order::class)->makePartial();
        $order->forceFill([
            'transaction_id' => 'KS9-100001',
            'courier' => 'pickup',
            'shipping_address' => 'Ambil di Toko (Local Pickup)',
            'subtotal' => 140000,
        ]);
        $order->shouldNotReceive('save'); // Mock: verifikasi save() tidak dipanggil

        // Act
        $result = BiteshipService::createOrder($order);

        // Assert
        $this->assertTrue($result['success']);
        $this->assertNull($result['waybill_id']);
        $this->assertStringContainsString('Local Pickup', $result['message']);
        Http::assertNothingSent();
    }

    public function test_missing_biteship_api_key_returns_failure_without_http_or_save(): void
    {
        // Arrange
        config()->set('services.biteship.api_key', null);
        Http::fake(); // Stub: pastikan tidak ada panggilan HTTP saat API key kosong
        /** @var Order&\Mockery\MockInterface $order */
        $order = Mockery::mock(Order::class)->makePartial();
        $order->forceFill([
            'transaction_id' => 'KS9-100002',
            'courier' => 'jne',
            'shipping_address' => 'Jl. Basuki Rahmat No. 10, Tuban',
            'subtotal' => 70000,
        ]);
        $order->shouldNotReceive('save'); // Mock: verifikasi tidak menyimpan perubahan order

        // Act
        $result = BiteshipService::createOrder($order);

        // Assert
        $this->assertFalse($result['success']);
        $this->assertNull($result['waybill_id']);
        $this->assertStringContainsString('BITESHIP_API_KEY', $result['message']);
        Http::assertNothingSent();
    }

    public function test_create_order_success_updates_order_and_logs_info_with_stub_mock_and_spy(): void
    {
        // Arrange
        config()->set('services.biteship.api_key', 'biteship_dummy_unit_key');
        config()->set('services.biteship.base_url', 'https://api.biteship.test/v1');
        config()->set('services.biteship.origin_postal_code', 62311);

        // Stub: respons API Rates & Create Order Biteship terdefinisi tanpa menyentuh server asli
        Http::fake([
            'https://api.biteship.test/v1/rates/couriers' => Http::response([
                'pricing' => [
                    [
                        'courier_code' => 'jne',
                        'courier_service_code' => 'reg',
                        'price' => 15000,
                    ],
                ],
            ], 200),
            'https://api.biteship.test/v1/orders' => Http::response([
                'id' => 'bs_ord_999',
                'courier' => [
                    'waybill_id' => 'WYB-TKS-001',
                ],
            ], 200),
        ]);

        // Spy: merekam pemanggilan Log::info tanpa mengganti perilakunya secara total
        Log::spy();

        // Mock: objek Order parsial terisolasi dari database, memverifikasi save() dipanggil 1 kali
        /** @var Order&\Mockery\MockInterface $order */
        $order = Mockery::mock(Order::class)->makePartial();
        $order->forceFill([
            'transaction_id' => 'KS9-100003',
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'email' => 'budi@gmail.com',
            'phone' => '081234567890',
            'shipping_address' => 'Jl. Basuki Rahmat No. 10',
            'postal_code' => '62311',
            'courier' => 'jne',
            'shipping_service' => 'Reguler',
            'subtotal' => 70000,
            'tracking_events' => [],
        ]);
        $order->setRelation('items', collect([]));
        $order->shouldReceive('save')->once()->andReturn(true);

        // Act
        $result = BiteshipService::createOrder($order);

        // Assert
        $this->assertTrue($result['success']);
        $this->assertSame('WYB-TKS-001', $result['waybill_id']);
        $this->assertSame('bs_ord_999', $result['biteship_order_id']);
        $this->assertSame('bs_ord_999', $order->biteship_order_id);
        $this->assertSame('WYB-TKS-001', $order->tracking_number);
        $this->assertSame('Shipped', (string) $order->status);
        $this->assertSame('jne', $order->courier);
        $this->assertSame('reg', $order->shipping_service);
        $this->assertCount(1, $order->tracking_events);
        Log::shouldHaveReceived('info')->atLeast()->once();
    }

    public function test_create_order_insufficient_bite_points_returns_friendly_error_and_logs_error(): void
    {
        // Arrange
        config()->set('services.biteship.api_key', 'biteship_dummy_unit_key');
        config()->set('services.biteship.base_url', 'https://api.biteship.test/v1');

        // Stub: simulasikan kegagalan saldo Bite Points kurang (HTTP 400)
        Http::fake([
            'https://api.biteship.test/v1/rates/couriers' => Http::response(['pricing' => []], 200),
            'https://api.biteship.test/v1/orders' => Http::response([
                'error' => 'Bite points tidak cukup untuk membuat order.',
            ], 400),
        ]);

        // Spy: amati pencatatan Log::error pada jalur kegagalan
        Log::spy();

        /** @var Order&\Mockery\MockInterface $order */
        $order = Mockery::mock(Order::class)->makePartial();
        $order->forceFill([
            'transaction_id' => 'KS9-100004',
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'email' => 'budi@gmail.com',
            'phone' => '081234567890',
            'shipping_address' => 'Jl. Diponegoro No. 5',
            'postal_code' => '62311',
            'courier' => 'jne',
            'shipping_service' => 'REG',
            'subtotal' => 70000,
        ]);
        $order->setRelation('items', collect([]));
        $order->shouldNotReceive('save'); // Mock: pastikan gagal API tidak menyimpan status Shipped

        // Act
        $result = BiteshipService::createOrder($order);

        // Assert
        $this->assertFalse($result['success']);
        $this->assertNull($result['waybill_id']);
        $this->assertStringContainsString('Top Up saldo', $result['message']);
        Log::shouldHaveReceived('error')->once();
    }

    public function test_create_order_network_exception_returns_error_and_logs_exception(): void
    {
        // Arrange
        config()->set('services.biteship.api_key', 'biteship_dummy_unit_key');
        config()->set('services.biteship.base_url', 'https://api.biteship.test/v1');

        // Stub: simulasikan timeout / network exception saat memanggil endpoint /orders
        Http::fake([
            'https://api.biteship.test/v1/rates/couriers' => Http::response(['pricing' => []], 200),
            'https://api.biteship.test/v1/orders' => function () {
                throw new \Exception('Connection timed out');
            },
        ]);

        // Spy: amati pemanggilan Log::error ketika exception tertangkap
        Log::spy();

        /** @var Order&\Mockery\MockInterface $order */
        $order = Mockery::mock(Order::class)->makePartial();
        $order->forceFill([
            'transaction_id' => 'KS9-100005',
            'first_name' => 'Siti',
            'last_name' => 'Aminah',
            'email' => 'siti@example.com',
            'phone' => '081299998888',
            'shipping_address' => 'Jl. Veteran No. 1',
            'postal_code' => '62311',
            'courier' => 'sicepat',
            'shipping_service' => 'HALU',
            'subtotal' => 85000,
        ]);
        $order->setRelation('items', collect([]));
        $order->shouldNotReceive('save'); // Mock: pastikan exception tidak mengeksekusi save()

        // Act
        $result = BiteshipService::createOrder($order);

        // Assert
        $this->assertFalse($result['success']);
        $this->assertNull($result['waybill_id']);
        $this->assertStringContainsString('Connection timed out', $result['message']);
        Log::shouldHaveReceived('error')->once();
    }

    public function test_order_courier_display_formats_pickup_couriers_and_fallbacks(): void
    {
        // Arrange
        $pickupOrder = new Order(['courier' => 'pickup', 'shipping_service' => '']);
        $jneRegOrder = new Order(['courier' => 'jne', 'shipping_service' => 'reg']);
        $sicepatOrder = new Order(['courier' => 'sicepat', 'shipping_service' => '']);
        $notesFallbackOrder = new Order(['courier' => '', 'shipping_service' => '', 'order_notes' => 'Catatan [Kurir: J&T Express - EZ]']);
        $emptyOrder = new Order(['courier' => '', 'shipping_service' => '', 'order_notes' => '']);

        // Act
        $pickupText = $pickupOrder->courier_display;
        $jneText = $jneRegOrder->courier_display;
        $sicepatText = $sicepatOrder->courier_display;
        $notesText = $notesFallbackOrder->courier_display;
        $emptyText = $emptyOrder->courier_display;

        // Assert
        $this->assertSame('Ambil di Toko (Local Pickup)', $pickupText);
        $this->assertSame('JNE - REG', $jneText);
        $this->assertSame('SiCepat', $sicepatText);
        $this->assertSame('J&T Express - EZ', $notesText);
        $this->assertSame('Kurir Pengiriman', $emptyText);
    }
}
