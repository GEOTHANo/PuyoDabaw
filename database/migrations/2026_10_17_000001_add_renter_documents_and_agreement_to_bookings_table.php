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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('renter_facebook_url', 255)->nullable()->after('renter_phone');
            $table->string('renter_id_path', 255)->nullable()->after('renter_facebook_url');
            $table->string('renter_id_original_name', 255)->nullable()->after('renter_id_path');
            $table->timestamp('renter_id_verified_at')->nullable()->after('renter_id_original_name');
            $table->foreignId('renter_id_verified_by')->nullable()->after('renter_id_verified_at')->constrained('users')->nullOnDelete();
            $table->boolean('agreement_accepted')->default(false)->after('renter_id_verified_by');
            $table->timestamp('agreement_accepted_at')->nullable()->after('agreement_accepted');
            $table->string('agreement_version', 20)->nullable()->after('agreement_accepted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('renter_id_verified_by');
            $table->dropColumn([
                'renter_facebook_url',
                'renter_id_path',
                'renter_id_original_name',
                'renter_id_verified_at',
                'agreement_accepted',
                'agreement_accepted_at',
                'agreement_version',
            ]);
        });
    }
};
