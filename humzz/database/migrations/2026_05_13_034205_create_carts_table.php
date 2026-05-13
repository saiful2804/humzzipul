<?php
// database/migrations/2025_01_01_000002_create_carts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('session_id')->nullable(); // untuk guest user
            $table->string('cart_token')->unique(); // unique token untuk cart
            $table->json('items')->nullable(); // items dalam JSON
            $table->decimal('subtotal', 15, 0)->default(0);
            $table->decimal('discount', 15, 0)->default(0);
            $table->decimal('total', 15, 0)->default(0);
            $table->string('status')->default('active'); // active, abandoned, converted
            $table->timestamp('expires_at')->nullable(); // cart expired
            $table->timestamps();
            
            // indexes
            $table->index('user_id');
            $table->index('session_id');
            $table->index('cart_token');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};