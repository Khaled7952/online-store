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
        Schema::create('show_and_hiddens', function (Blueprint $table) {
            $table->id();
            $table->boolean('categories_in_menu')->default(true);
            $table->boolean('categories')->default(true);
            $table->boolean('brands')->default(true);
            $table->boolean('new_arrival')->default(true);
            $table->boolean('offers')->default(true);
            $table->boolean('flash_offers')->default(true);
            $table->boolean('video')->default(true);
            $table->boolean('features')->default(true);
            $table->boolean('language')->default(true);
            $table->boolean('ads')->default(true);
            $table->boolean('best_seller')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('show_and_hiddens');
    }
};
