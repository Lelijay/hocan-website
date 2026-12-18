<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('news_id')->constrained()->cascadeOnDelete();
            $table->string('image');
            $table->string('caption', 300)->nullable();
            $table->string('alt', 200)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['news_id', 'is_published', 'sort_order'], 'gallery_images_news_order_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_images');
    }
};
