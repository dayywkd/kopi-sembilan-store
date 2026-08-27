<?php

namespace App\Models;

use App\States\Order\OrderStatus;
use App\States\Order\Shipped as ShippedState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\ModelStates\HasStates;

class Order extends Model
{
    use HasFactory, HasStates;

    protected $fillable = [
        'uuid',
        'transaction_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'shipping_address',
        'city',
        'postal_code',
        'order_notes',
        'payment_method',
        'subtotal',
        'shipping_cost',
        'total_paid',
        'status',
        'biteship_area_id',
        'biteship_area_name',
        'biteship_order_id',
        'tracking_number',
        'tracking_events',
        'tracking_synced_at',
        'courier',
        'shipping_service',
        'user_id',
        'coupon_code',
        'discount_amount',
        'payment_proof_path',
        'payment_proof_uploaded_at',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'tracking_events' => 'array',
        'tracking_synced_at' => 'datetime',
        'payment_proof_uploaded_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) \Illuminate\Support\Str::uuid();
            }
        });

        static::updated(function ($order) {
            if ($order->isDirty('status')) {
                if (!empty($order->email)) {
                    try {
                        \Illuminate\Support\Facades\Mail::to($order->email)
                            ->send(new \App\Mail\OrderStatusChanged($order));
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::error('Gagal mengirim email update status order #' . $order->transaction_id . ': ' . $e->getMessage());
                    }
                }
            }
        });
    }

    /**
     * Relasi ke model OrderItem (Satu pesanan memiliki banyak item produk terlampir)
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Accessor untuk format Rupiah standar tanpa kode unik.
     */
    public function getFormattedTotalPaidAttribute()
    {
        return 'Rp ' . number_format((int) $this->total_paid, 0, ',', '.');
    }

    /**
     * Mendapatkan nilai status sebagai string murni (misal: 'Shipped').
     * Berguna agar kode lama yang membandingkan string tetap berjalan.
     */
    public function getStatusStringAttribute(): string
    {
        $status = $this->status;
        return $status instanceof OrderStatus ? (string) $status : (string) $status;
    }

    /**
     * Accessor untuk nama lengkap Kurir & Layanan Pengiriman (contoh: JNE - REG, SiCepat - GOKIL, Ambil di Toko).
     */
    public function getCourierDisplayAttribute(): string
    {
        $courierCode = strtoupper(trim($this->courier ?? ''));
        $serviceCode = strtoupper(trim($this->shipping_service ?? ''));

        // Cek jika pesanan adalah pickup / ambil di toko
        if ($courierCode === 'PICKUP' || str_contains(strtolower($this->shipping_address ?? ''), 'ambil di toko')) {
            return 'Ambil di Toko (Local Pickup)';
        }

        // Cek fallback jika kurir disimpan di order_notes lama
        if (!$courierCode && preg_match('/\[Kurir:\s*([^\]]+)\]/', ($this->order_notes ?? ''), $matches)) {
            return trim($matches[1]);
        }

        $brandName = match ($courierCode) {
            'JNE' => 'JNE',
            'SICEPAT' => 'SiCepat',
            'JNT', 'J&T' => 'J&T Express',
            'POS' => 'POS Indonesia',
            'ANTERAJA' => 'AnterAja',
            'LION' => 'Lion Parcel',
            'TIKI' => 'TIKI',
            'GOJEK' => 'GoSend',
            'GRAB' => 'GrabExpress',
            default => $courierCode ?: '',
        };

        if ($brandName && $serviceCode && $brandName !== $serviceCode) {
            return $brandName . ' - ' . $serviceCode;
        }

        if ($brandName) {
            return $brandName;
        }

        if ($serviceCode) {
            return $serviceCode;
        }

        return 'Kurir Pengiriman';
    }

    /**
     * Mencoba melakukan transisi status dengan aturan state machine.
     * Jika transisi tidak diizinkan, melempar exception.
     *
     * @param  string|class-string<OrderStatus>  $newStatus
     * @throws \Spatie\ModelStates\Exceptions\TransitionNotFound
     */
    public function transitionStatus(string $newStatus): void
    {
        $this->status->transitionTo($newStatus);
    }
}
