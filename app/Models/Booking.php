<?php

namespace App\Models;

use App\Constants\BookingStatusConstant;
use Database\Factories\BookingFactory;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'event_id',
        'seats_count',
        'seat_price',
        'total_amount',
        'status',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => BookingStatusConstant::class,
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeOnlyHold(Builder $query)
    {
        $query->where('expires_at', '>', now())->where('status', BookingStatusConstant::HOLD);
    }

    public function getIsHoldAttribute(): bool
    {
        return $this->expires_at->isFuture() || $this->status === BookingStatusConstant::HOLD;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expires_at->isPast() || $this->status === BookingStatusConstant::EXPIRED;
    }

    public function getIsConfirmedAttribute(): bool
    {
        return $this->status === BookingStatusConstant::CONFIRMED;
    }

    public function getIsCancelledAttribute(): bool
    {
        return $this->status === BookingStatusConstant::CANCELLED;
    }
}
