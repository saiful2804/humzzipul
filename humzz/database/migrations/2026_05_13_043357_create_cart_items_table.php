<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->onDelete('cascade');
            // JANGAN pakai foreign key ke products dulu
            $table->unsignedBigInteger('product_id');
            $table->string('product_name');
            $table->string('memory')->nullable();
            $table->string('color')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('price', 15, 0);
            $table->decimal('subtotal', 15, 0);
            $table->timestamps();
            
            $table->index('cart_id');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};