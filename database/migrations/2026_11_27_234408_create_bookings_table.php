<?php

use App\Constants\BookingStatusConstant;
use App\Models\Event;
use App\Models\User;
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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained();
            $table->foreignIdFor(Event::class)->constrained();
            $table->integer('seats_count');
            $table->decimal('seat_price', 8, 2);
            $table->decimal('total_amount', 8, 2);
            $table->timestamp('expires_at')->nullable();
            $table->string('status')->default(BookingStatusConstant::HOLD->value);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
