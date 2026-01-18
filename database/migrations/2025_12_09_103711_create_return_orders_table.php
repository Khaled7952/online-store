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
        Schema::create('return_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('contacts')->cascadeOnDelete();
            $table->json('products')->nullable();
            $table->decimal('shipping_cost', 10, 2)->default(0);
            $table->decimal('refund_total', 10, 2)->default(0);
            $table->enum('status', ['pending', 'shipping', 'returned'])->default('pending');
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_orders');
    }
};
