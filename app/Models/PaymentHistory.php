<?php

namespace App\Models;

use App\Constants\PaymentStatusConstant;
use Database\Factories\PaymentHistoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentHistory extends Model
{
    /** @use HasFactory<PaymentHistoryFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'payment_id',
        'status',
        'date',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
            'status' => PaymentStatusConstant::class,
            'payload' => 'array',
        ];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
