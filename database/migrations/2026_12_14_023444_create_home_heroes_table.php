<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_heroes', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow');
            $table->string('title_line_one');
            $table->string('title_line_two');
            $table->string('title_highlight');
            $table->text('description');
            $table->string('primary_button_text');
            $table->string('secondary_button_text');
            $table->string('image');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_heroes');
    }
};