<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_features', function (Blueprint $table) {
            $table->id();

            // Relasi kategori
            $table->foreignId('feature_category_id')
                ->nullable()
                ->constrained('feature_categories')
                ->nullOnDelete();

            // Informasi fitur
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');

            $table->string('icon')->default('bi-grid');
            $table->string('icon_color')->default('#FF4B12');
            $table->string('icon_background')->default('#FFF1E8');

            $table->string('image')->nullable();

            // Informasi slider fitur unggulan
            $table->string('featured_title')->nullable();
            $table->text('featured_description')->nullable();
            $table->string('featured_image')->nullable();
            $table->json('featured_points')->nullable();

            // Informasi halaman detail
            $table->string('detail_title')->nullable();
            $table->text('detail_description')->nullable();
            $table->string('detail_image')->nullable();
            $table->json('detail_sections')->nullable();

            // Pengaturan tampilan
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedInteger('featured_sort_order')->default(0);

            $table->boolean('is_active')->default(true);
            $table->boolean('show_on_catalog')->default(true);
            $table->boolean('show_on_featured')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_features');
    }
};