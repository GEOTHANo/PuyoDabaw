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
        Schema::table('units', function (Blueprint $table) {
            $table->decimal('security_deposit', 12, 2)->default(0.00)->after('cleaning_fee');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('security_deposit', 12, 2)->default(0.00)->after('total_amount');
            $table->string('security_deposit_status', 30)->default('not_required')->index()->after('security_deposit');
            $table->decimal('security_deposit_deduction', 12, 2)->default(0.00)->after('security_deposit_status');
            $table->decimal('security_deposit_returned', 12, 2)->default(0.00)->after('security_deposit_deduction');
            $table->text('security_deposit_notes')->nullable()->after('security_deposit_returned');
            $table->timestamp('security_deposit_released_at')->nullable()->after('security_deposit_notes');
            $table->foreignId('security_deposit_released_by')->nullable()->constrained('users')->nullOnDelete()->after('security_deposit_released_at');

            $table->timestamp('checkout_confirmed_at')->nullable()->after('security_deposit_released_by');
            $table->string('refund_method', 30)->nullable()->after('checkout_confirmed_at');
            $table->string('refund_account_name', 150)->nullable()->after('refund_method');
            $table->text('refund_account_number')->nullable()->after('refund_account_name');
            $table->text('refund_notes')->nullable()->after('refund_account_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['security_deposit_released_by']);
            $table->dropColumn([
                'security_deposit',
                'security_deposit_status',
                'security_deposit_deduction',
                'security_deposit_returned',
                'security_deposit_notes',
                'security_deposit_released_at',
                'security_deposit_released_by',
                'checkout_confirmed_at',
                'refund_method',
                'refund_account_name',
                'refund_account_number',
                'refund_notes',
            ]);
        });

        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn('security_deposit');
        });
    }
};
