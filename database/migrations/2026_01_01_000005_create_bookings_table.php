<?php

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
            $table->string('booking_reference', 30)->unique();
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();
            $table->string('renter_name', 150);
            $table->string('renter_email', 255)->index();
            $table->string('renter_phone', 30)->nullable();
            $table->unsignedInteger('guest_count');
            $table->date('check_in_date')->index();
            $table->date('check_out_date')->index();
            $table->unsignedInteger('night_count');
            $table->decimal('nightly_rate', 12, 2);
            $table->decimal('cleaning_fee', 12, 2)->default(0.00);
            $table->decimal('total_amount', 12, 2);
            $table->string('booking_status', 40)->default('pending_review')->index();
            $table->string('payment_status', 30)->default('unpaid')->index();
            $table->text('special_requests')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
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
