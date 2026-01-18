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
        Schema::create('paymob_settings', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('live');
            $table->string('base_url')->default('https://ksa.paymob.com');
            $table->string('hmac')->nullable();
            $table->text('api_key')->nullable();
            $table->text('secret_key')->nullable();
            $table->text('public_key')->nullable();
            $table->string('integration_id')->nullable();
            $table->string('iframe_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paymob_settings');
    }
};
