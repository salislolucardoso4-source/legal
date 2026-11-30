<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->json('badge_text')->nullable();
            $table->json('title');
            $table->json('subtitle')->nullable();
            $table->json('description')->nullable();
            $table->string('bg_image')->nullable();
            $table->json('cta_button_text')->nullable();
            $table->string('cta_button_url')->nullable();
            $table->json('secondary_button_text')->nullable();
            $table->string('secondary_button_url')->nullable();
            $table->string('layer_alignment')->default('left'); // left, center, right
            $table->string('layer_animation')->default('fade-up'); // fade-up, slide-left, zoom-in
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('sort_order');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};
