<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shipping_settings', function (Blueprint $table) {
    $table->string('id')->primary();
    $table->string('sender_id');
    $table->string('sender_name');
    $table->string('sender_email')->nullable();
    $table->string('sender_phone');
    $table->string('sender_country')->default('SA');
    $table->string('sender_governorate')->nullable();
    $table->string('sender_city');
    $table->string('sender_district')->nullable();
    $table->string('sender_street');
    $table->string('sender_building_no')->nullable();
    $table->string('sender_postcode')->nullable();
    $table->string('sender_secondary_number')->nullable();
    $table->decimal('sender_lat', 10, 8)->nullable();
    $table->decimal('sender_lng', 11, 8)->nullable();
    $table->string('shipping_provider')->default('tryoto');
    $table->string('api_base_url')->nullable();
    $table->text('api_token')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_settings');
    }
};
