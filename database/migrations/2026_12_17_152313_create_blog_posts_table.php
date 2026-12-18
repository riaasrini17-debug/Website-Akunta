<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('blog_category_id')
                ->nullable()
                ->constrained('blog_categories')
                ->nullOnDelete();

            // Informasi artikel
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->text('excerpt');

            // Detail artikel
            $table->json('content')->nullable();
            $table->text('quote')->nullable();
            $table->json('tags')->nullable();

            // Informasi penulis
            $table->string('author_name')->default('Akunta Team');

            $table->string('author_description')
                ->default('Tim konten dan edukasi Akunta');

            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('reading_time')->default(5);

            // Status publikasi
            $table->string('status')->default('draft');

            // Pengaturan tampilan
            $table->boolean('is_editor_choice')->default(false);
            $table->boolean('show_on_featured')->default(false);
            $table->boolean('show_on_blog')->default(true);
            $table->boolean('show_on_home')->default(false);

            // Pengaturan urutan
            $table->unsignedInteger('featured_sort_order')->default(0);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};