<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_values', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->text('description');
            $table->string('icon')->default('bi-star');
            $table->string('icon_color')->default('#FF4B12');

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_values');
    }
};