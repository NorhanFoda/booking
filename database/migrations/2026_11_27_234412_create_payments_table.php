<?php

use App\Constants\PaymentStatusConstant;
use App\Models\Booking;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Booking::class)->constrained();
            $table->string('transaction_id')->unique();
            $table->integer('seats_count');
            $table->decimal('seat_price', 8, 2);
            $table->decimal('total_amount', 8, 2);
            $table->timestamp('date');
            $table->string('status')->default(PaymentStatusConstant::PENDING);
            $table->string('payment_url');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
