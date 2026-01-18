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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->string('name');

            $table->string('email');

            $table->string('phone');

            $table->string('order_number');

            $table->json('products');

            $table->string('attachment');

            $table->text('message')->nullable();

            $table->boolean('is_read')->default(false);

            $table->text('admin_reply')->nullable();

            $table->boolean('replay_status')->default(false);

            // add SoftDelete php artisan make:migration add_deleted_at_to_contacts_table --table=contacts

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
