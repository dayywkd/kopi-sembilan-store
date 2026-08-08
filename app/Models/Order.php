<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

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
                // Otomatis buat pengiriman Biteship & dapatkan resi saat status berubah menjadi Paid, Packing, atau Shipped
                if (in_array($order->status, ['Paid', 'Packing', 'Shipped']) && empty($order->biteship_order_id) && $order->courier !== 'pickup') {
                    try {
                        \App\Services\BiteshipService::createOrder($order);
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Gagal membuat pengiriman otomatis Biteship #' . $order->transaction_id . ': ' . $e->getMessage());
                    }
                }

                try {
                    \Illuminate\Support\Facades\Mail::to($order->email)
                        ->send(new \App\Mail\OrderStatusChanged($order));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Gagal mengirim email update status order #' . $order->transaction_id . ': ' . $e->getMessage());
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
}
