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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manager_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('unit_type_id')->constrained('unit_types')->restrictOnDelete();
            $table->string('unit_name', 200);
            $table->text('description')->nullable();
            $table->string('address', 500);
            $table->string('city', 100)->index();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('map_place_id', 255)->nullable();
            $table->text('location_notes')->nullable();
            $table->unsignedInteger('capacity')->index();
            $table->unsignedInteger('bedrooms')->default(1);
            $table->decimal('bathrooms', 3, 1)->nullable()->default(1.0);
            $table->decimal('price_per_night', 12, 2);
            $table->decimal('cleaning_fee', 12, 2)->default(0.00);
            $table->string('status', 30)->default('draft')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
