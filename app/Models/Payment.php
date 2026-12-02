<?php

namespace App\Models;

use App\Constants\PaymentStatusConstant;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_id',
        'transaction_id',
        'seats_count',
        'seat_price',
        'total_amount',
        'date',
        'status',
        'payment_url',
    ];

    protected function casts(): array
    {
        return [
            'seat_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'date' => 'date',
            'status' => PaymentStatusConstant::class,
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function history(): HasMany
    {
        return $this->hasMany(PaymentHistory::class);
    }

    public function latestHistory(): HasOne
    {
        return $this->hasOne(PaymentHistory::class)->latestOfMany();
    }
}
