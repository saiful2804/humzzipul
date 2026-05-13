<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 15, 0);
            $table->decimal('old_price', 15, 0)->nullable();
            $table->string('sku')->unique();
            $table->string('category')->nullable();
            $table->string('brand')->default('Xiaomi');
            $table->json('specifications')->nullable();
            
            // INI YANG PENTING - FIELD YANG SEBELUMNYA ERROR
            $table->json('memory_options')->nullable();   // RAM/Storage options
            $table->json('color_options')->nullable();    // Color options
            $table->string('selected_memory')->nullable();
            $table->string('selected_color')->nullable();
            
            $table->integer('stock')->default(0);
            $table->string('image_url')->nullable();
            $table->json('gallery')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('views')->default(0);
            $table->timestamps();
            
            // Indexes
            $table->index('category');
            $table->index('brand');
            $table->index('price');
            $table->index('slug');
            $table->index('sku');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};