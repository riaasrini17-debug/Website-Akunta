<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('role');
            $table->string('image')->nullable();
            $table->text('text');

            $table->unsignedTinyInteger('rating')->default(5);

            $table->unsignedInteger('sort_order')->default(0);

            $table->boolean('show_on_home')->default(false);
            $table->boolean('show_on_portfolio')->default(true);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};