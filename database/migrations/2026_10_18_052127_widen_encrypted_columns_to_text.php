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
            $table->text('renter_phone')->nullable()->change();
            $table->text('unit_code')->nullable()->change();
            $table->text('renter_id_path')->nullable()->change();
            $table->text('renter_id_original_name')->nullable()->change();
            $table->text('special_requests')->nullable()->change();
            $table->text('access_instructions')->nullable()->change();
        });

        Schema::table('booking_messages', function (Blueprint $table) {
            $table->text('sender_name')->change();
            $table->text('body')->change();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->text('receipt_path')->nullable()->change();
        });

        Schema::table('manager_profiles', function (Blueprint $table) {
            $table->text('avatar_path')->nullable()->change();
            $table->text('credential_document_path')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('renter_phone', 30)->nullable()->change();
            $table->string('unit_code', 100)->nullable()->change();
            $table->string('renter_id_path', 255)->nullable()->change();
            $table->string('renter_id_original_name', 255)->nullable()->change();
            $table->text('special_requests')->nullable()->change();
            $table->text('access_instructions')->nullable()->change();
        });

        Schema::table('booking_messages', function (Blueprint $table) {
            $table->string('sender_name', 150)->change();
            $table->text('body')->change();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('receipt_path', 500)->nullable()->change();
        });

        Schema::table('manager_profiles', function (Blueprint $table) {
            $table->string('avatar_path', 500)->nullable()->change();
            $table->string('credential_document_path', 500)->nullable()->change();
        });
    }
};
