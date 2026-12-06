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
            $table->unsignedInteger('beds')->default(1)->after('bedrooms');
            $table->string('province', 100)->nullable()->after('city');
            $table->string('barangay', 100)->nullable()->after('province');
            $table->string('nearby_landmark', 255)->nullable()->after('barangay');
            $table->json('amenities')->nullable()->after('description');
            $table->text('custom_amenities')->nullable()->after('amenities');
            $table->decimal('extra_guest_fee', 12, 2)->nullable()->after('cleaning_fee');
            $table->string('check_in_time', 5)->nullable()->default('14:00')->after('price_per_night');
            $table->string('check_out_time', 5)->nullable()->default('12:00')->after('check_in_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn([
                'beds',
                'province',
                'barangay',
                'nearby_landmark',
                'amenities',
                'custom_amenities',
                'extra_guest_fee',
                'check_in_time',
                'check_out_time',
            ]);
        });
    }
};
