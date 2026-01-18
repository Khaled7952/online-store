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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            //  بيانات أساسية
            $table->string('company_name')->default('Matrix Clouds');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('address')->nullable();
            $table->text('google_map')->nullable();

            //  اللوجوهات
            $table->string('logo_header')->nullable();
            $table->string('logo_footer')->nullable();
            $table->string('logo_invoice')->nullable();

            //  الفروع
            $table->json('branches')->nullable();

            //  بيانات الشركة الضريبية
            $table->string('commercial_register')->nullable();
            $table->string('tax_number')->nullable();
            $table->decimal('tax_percentage', 5, 2)->default(0);

            //  السوشيال ميديا
            $table->json('social_links')->nullable();

            //   (Features) (JSON)
            $table->json('features')->nullable();
            //  الفيديو
            $table->string('video_link')->nullable();
            $table->string('video_background')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
