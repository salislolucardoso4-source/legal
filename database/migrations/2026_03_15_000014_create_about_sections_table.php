<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();
            $table->json('section_tag')->nullable();
            $table->json('title');
            $table->json('description')->nullable();
            $table->string('image_path', 1000)->nullable();
            $table->json('badge_title')->nullable();
            $table->json('badge_subtitle')->nullable();
            $table->json('feature_1_title')->nullable();
            $table->json('feature_1_desc')->nullable();
            $table->json('feature_2_title')->nullable();
            $table->json('feature_2_desc')->nullable();
            $table->json('feature_3_title')->nullable();
            $table->json('feature_3_desc')->nullable();
            $table->json('feature_4_title')->nullable();
            $table->json('feature_4_desc')->nullable();
            $table->json('primary_btn_text')->nullable();
            $table->string('primary_btn_url', 500)->nullable();
            $table->json('secondary_btn_text')->nullable();
            $table->string('secondary_btn_url', 500)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};
