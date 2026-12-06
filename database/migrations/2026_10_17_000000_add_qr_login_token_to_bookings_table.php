<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('qr_login_token', 64)->nullable()->unique()->after('booking_reference');
        });

        // Backfill a secure login token for any reservations created before this column existed.
        foreach (DB::table('bookings')->whereNull('qr_login_token')->pluck('id') as $id) {
            DB::table('bookings')->where('id', $id)->update([
                'qr_login_token' => Str::random(48),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique(['qr_login_token']);
            $table->dropColumn('qr_login_token');
        });
    }
};
