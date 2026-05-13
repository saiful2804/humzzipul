<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            // HAPUS foreign key constraint ke products dulu
            $table->unsignedBigInteger('product_id')->nullable();
            // $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null'); // COMMENT DULU
            $table->string('product_name');
            $table->string('memory')->nullable();
            $table->string('color')->nullable();
            $table->integer('quantity');
            $table->decimal('price', 15, 0);
            $table->decimal('subtotal', 15, 0);
            $table->json('product_snapshot')->nullable();
            $table->timestamps();
            
            $table->index('order_id');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};