<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prediction_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('prediction_year');
            $table->unsignedTinyInteger('prediction_month');
            $table->unsignedInteger('vessel_count');
            $table->unsignedTinyInteger('weather_index');
            $table->decimal('predicted_loading_total', 14, 2);
            $table->decimal('predicted_unloading_total', 14, 2);
            $table->unsignedInteger('training_sample_size');
            $table->json('loading_model');
            $table->json('unloading_model');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediction_results');
    }
};
