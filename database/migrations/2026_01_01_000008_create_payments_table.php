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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->restrictOnDelete();
            $table->foreignId('manager_payment_method_id')->nullable()->constrained('manager_payment_methods')->nullOnDelete();
            $table->string('payment_reference', 100)->unique();
            $table->string('provider_transaction_id', 255)->nullable()->index();
            $table->string('payment_method', 50);
            $table->decimal('amount', 12, 2);
            $table->string('payment_status', 30)->default('pending')->index();
            $table->string('receipt_path', 500)->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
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
