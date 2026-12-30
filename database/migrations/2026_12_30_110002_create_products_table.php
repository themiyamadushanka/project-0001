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
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name');
            $table->integer('price');
            $table->integer('old_price')->default(0);
            // Sprite index (0-15) or uploaded image path
            $table->string('image')->default('0');
            $table->string('summary', 200);
            $table->text('overview')->nullable();
            // List of key/value specs stored as JSON
            $table->json('specs')->nullable();
            $table->integer('warranty_months')->default(12);
            $table->integer('stock')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
