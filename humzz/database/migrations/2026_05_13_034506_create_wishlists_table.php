<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // HAPUS foreign key constraint ke products dulu
            $table->unsignedBigInteger('product_id');
            // $table->foreignId('product_id')->constrained()->onDelete('cascade'); // COMMENT DULU
            $table->string('variant')->nullable();
            $table->timestamps();
            
            // Unique constraint
            $table->unique(['user_id', 'product_id', 'variant']);
            
            // Indexes
            $table->index('user_id');
            $table->index('product_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};