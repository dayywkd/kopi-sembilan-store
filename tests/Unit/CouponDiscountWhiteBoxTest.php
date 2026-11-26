<?php

namespace Tests\Unit;

use App\Models\Coupon;
use Tests\TestCase;

class CouponDiscountWhiteBoxTest extends TestCase
{
    /**
     * TC-WB-01: Kupon tidak aktif (D1 = True via !$this->is_active).
     * Menutup statement S1, S2 dan branch B1.
     */
    public function test_tc_wb_01_inactive_coupon_returns_zero(): void
    {
        // Arrange
        $coupon = new Coupon([
            'code' => 'KOPIOFF',
            'type' => 'percent',
            'value' => 20,
            'minimum_subtotal' => 50000,
            'is_active' => false,
        ]);
        $subtotal = 150000.0;

        // Act
        $discount = $coupon->discountFor($subtotal);

        // Assert
        $this->assertSame(0.0, $discount);
    }

    /**
     * TC-WB-02: Subtotal di bawah minimal belanja (D1 = True via $subtotal < minimum_subtotal).
     * Menutup statement S1, S2 dan branch B1.
     */
    public function test_tc_wb_02_subtotal_below_minimum_returns_zero(): void
    {
        // Arrange
        $coupon = new Coupon([
            'code' => 'MIN100K',
            'type' => 'fixed',
            'value' => 15000,
            'minimum_subtotal' => 100000,
            'is_active' => true,
        ]);
        $subtotal = 75000.0;

        // Act
        $discount = $coupon->discountFor($subtotal);

        // Assert
        $this->assertSame(0.0, $discount);
    }

    /**
     * TC-WB-03: Kupon sudah kedaluwarsa (D1 = False, D2 = True).
     * Menutup statement S1, S3, S4 dan branch B2, B3.
     */
    public function test_tc_wb_03_expired_coupon_returns_zero(): void
    {
        // Arrange
        $coupon = new Coupon([
            'code' => 'EXPIRED9',
            'type' => 'percent',
            'value' => 10,
            'minimum_subtotal' => 50000,
            'expires_at' => now()->subDay(),
            'is_active' => true,
        ]);
        $subtotal = 150000.0;

        // Act
        $discount = $coupon->discountFor($subtotal);

        // Assert
        $this->assertSame(0.0, $discount);
    }

    /**
     * TC-WB-04: Kuota pemakaian kupon telah habis (D1 = False, D2 = False, D3 = True).
     * Menutup statement S1, S3, S5, S6 dan branch B2, B4, B5.
     */
    public function test_tc_wb_04_usage_limit_reached_returns_zero(): void
    {
        // Arrange
        $coupon = new Coupon([
            'code' => 'LIMIT5',
            'type' => 'fixed',
            'value' => 20000,
            'minimum_subtotal' => 50000,
            'expires_at' => now()->addDays(7),
            'usage_limit' => 5,
            'used_count' => 5,
            'is_active' => true,
        ]);
        $subtotal = 150000.0;

        // Act
        $discount = $coupon->discountFor($subtotal);

        // Assert
        $this->assertSame(0.0, $discount);
    }

    /**
     * TC-WB-05: Kupon persentase valid menghitung diskon proporsional (D1..D3 = False, D4 = True).
     * Menutup statement S1, S3, S5, S7, S8, S10 dan branch B2, B4, B6, B7.
     */
    public function test_tc_wb_05_valid_percent_coupon_calculates_percentage_discount(): void
    {
        // Arrange
        $coupon = new Coupon([
            'code' => 'SEMBILAN15',
            'type' => 'percent',
            'value' => 15,
            'minimum_subtotal' => 100000,
            'expires_at' => now()->addDays(7),
            'usage_limit' => 10,
            'used_count' => 2,
            'is_active' => true,
        ]);
        $subtotal = 200000.0;

        // Act
        $discount = $coupon->discountFor($subtotal);

        // Assert
        $this->assertSame(30000.0, $discount);
    }

    /**
     * TC-WB-06: Kupon nominal tetap valid menghitung potongan langsung (D1..D3 = False, D4 = False).
     * Menutup statement S1, S3, S5, S7, S9, S10 dan branch B2, B4, B6, B8.
     */
    public function test_tc_wb_06_valid_fixed_coupon_calculates_fixed_discount(): void
    {
        // Arrange
        $coupon = new Coupon([
            'code' => 'HEMAT25K',
            'type' => 'fixed',
            'value' => 25000,
            'minimum_subtotal' => 100000,
            'expires_at' => null,
            'usage_limit' => null,
            'used_count' => 0,
            'is_active' => true,
        ]);
        $subtotal = 200000.0;

        // Act
        $discount = $coupon->discountFor($subtotal);

        // Assert
        $this->assertSame(25000.0, $discount);
    }

    /**
     * TC-WB-07: Pengamanan batas min(subtotal, max(0, discount)) mencegah diskon minus atau melebihi subtotal.
     */
    public function test_tc_wb_07_discount_is_clamped_between_zero_and_subtotal(): void
    {
        // Arrange
        $overDiscountCoupon = new Coupon([
            'code' => 'POTONG250K',
            'type' => 'fixed',
            'value' => 250000,
            'minimum_subtotal' => 50000,
            'is_active' => true,
        ]);
        $negativeCoupon = new Coupon([
            'code' => 'MINUS10K',
            'type' => 'fixed',
            'value' => -10000,
            'minimum_subtotal' => 0,
            'is_active' => true,
        ]);

        // Act
        $clampedMax = $overDiscountCoupon->discountFor(100000.0);
        $clampedMin = $negativeCoupon->discountFor(100000.0);

        // Assert
        $this->assertSame(100000.0, $clampedMax);
        $this->assertSame(0.0, $clampedMin);
    }
}
