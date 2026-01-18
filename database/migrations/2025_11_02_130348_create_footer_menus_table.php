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
        Schema::create('footer_menus', function (Blueprint $table) {
            $table->id();
            $table->string('part_one_name')->nullable();
            $table->string('part_two_name')->nullable();
            $table->json('part_one_links')->nullable();
            $table->json('part_two_links')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_menus');
    }
};
