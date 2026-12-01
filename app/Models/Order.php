<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'status', 'payment_method', 'payment_status',
        'payment_reference', 'paid_at', 'subtotal', 'tax', 'shipping', 'total',
        'customer_name', 'customer_email', 'customer_phone', 'company',
        'tax_office', 'tax_number', 'shipping_address', 'city', 'district', 'note',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public const STATUSES = [
        'pending' => 'Beklemede',
        'confirmed' => 'Onaylandı',
        'processing' => 'Hazırlanıyor',
        'shipped' => 'Kargoya Verildi',
        'delivered' => 'Teslim Edildi',
        'cancelled' => 'İptal Edildi',
    ];

    public const PAYMENT_METHODS = [
        'bank_transfer' => 'Havale / EFT',
        'credit_card' => 'Kredi Kartı',
    ];

    public const PAYMENT_STATUSES = [
        'pending' => 'Ödeme Bekleniyor',
        'paid' => 'Ödendi',
        'failed' => 'Başarısız',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status;
    }

    public function markAsPaid(?string $reference = null): void
    {
        $this->update([
            'payment_status' => 'paid',
            'payment_reference' => $reference,
            'paid_at' => now(),
            'status' => $this->status === 'pending' ? 'confirmed' : $this->status,
        ]);
    }

    public static function generateNumber(): string
    {
        return 'ALB-'.now()->format('Ymd').'-'.strtoupper(substr(uniqid(), -6));
    }
}
