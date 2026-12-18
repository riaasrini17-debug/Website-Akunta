<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_plan_periods', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pricing_plan_id')
                ->constrained('pricing_plans')
                ->cascadeOnDelete();

            $table->enum('period', ['monthly', 'yearly']);

            $table->string('name');
            $table->text('description');

            $table->unsignedBigInteger('price')->nullable();
            $table->boolean('is_custom_price')->default(false);
            $table->string('custom_price_text')->default('Hubungi Kami');

            $table->string('icon')->default('bi-box-seam');
            $table->string('icon_color')->default('#FF4B12');
            $table->string('icon_background')->default('#FFF1E8');

            $table->json('features')->nullable();

            $table->boolean('is_popular')->default(false);
            $table->string('popular_label')->default('Paling Populer');

            $table->string('button_text')->default('Pilih Paket');
            $table->text('whatsapp_message')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(['pricing_plan_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_plan_periods');
    }
};