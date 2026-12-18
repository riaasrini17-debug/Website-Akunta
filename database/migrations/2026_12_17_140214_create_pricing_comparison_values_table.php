<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_comparison_values', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pricing_comparison_id')
                ->constrained('pricing_comparisons')
                ->cascadeOnDelete();

            $table->foreignId('pricing_plan_id')
                ->constrained('pricing_plans')
                ->cascadeOnDelete();

            $table->enum('value_type', [
                'available',
                'unavailable',
                'text',
            ])->default('unavailable');

            $table->string('value_text')->nullable();

            $table->timestamps();

            $table->unique([
                'pricing_comparison_id',
                'pricing_plan_id',
            ], 'pcv_comparison_plan_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_comparison_values');
    }
};