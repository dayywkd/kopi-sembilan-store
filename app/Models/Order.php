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
                // Ambil nilai status sebagai string (state object atau string mentah)
                $statusValue = $order->status instanceof OrderStatus
                    ? (string) $order->status
                    : (string) $order->status;

                // Otomatis buat pengiriman Biteship & dapatkan resi HANYA saat status berubah menjadi Shipped
                if ($statusValue === 'Shipped' && empty($order->biteship_order_id) && $order->courier !== 'pickup') {
                    try {
                        \App\Services\BiteshipService::createOrder($order);
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::error('Gagal membuat pengiriman otomatis Biteship #' . $order->transaction_id . ': ' . $e->getMessage());
                    }
                }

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
