<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('menus')->cascadeOnDelete();
            $table->json('title');
            $table->string('type')->default('custom'); // 'page' or 'custom'
            $table->foreignId('page_id')->nullable()->constrained('pages')->nullOnDelete();
            $table->string('custom_url')->nullable();
            $table->string('location')->default('header'); // 'header' or 'footer'
            $table->string('target')->default('_self'); // '_self' or '_blank'
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['location', 'sort_order']);
            $table->index('parent_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
