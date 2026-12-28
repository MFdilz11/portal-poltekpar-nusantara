<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 180)->unique();
            $table->string('category', 80)->index();
            $table->string('category_label', 80);
            $table->text('subtitle')->nullable();
            $table->text('summary');
            $table->json('description');
            $table->string('duration', 80);
            $table->string('duration_short', 50);
            $table->string('duration_hours', 80)->nullable();
            $table->unsignedInteger('price');
            $table->unsignedInteger('min_participants')->default(20);
            $table->unsignedInteger('max_participants')->nullable();
            $table->string('location', 150);
            $table->string('location_short', 80)->nullable();
            $table->json('itinerary')->nullable();
            $table->json('facilities')->nullable();
            $table->string('thumbnail', 255);
            $table->string('thumbnail_alt', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};
