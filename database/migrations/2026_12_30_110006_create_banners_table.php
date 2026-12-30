<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('image');
            $table->string('link', 2048)->default('#deals');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_live')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
