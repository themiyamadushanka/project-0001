<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_name');
            $table->string('phone');
            $table->string('address')->nullable();
            // Delivery or Pickup
            $table->string('method')->default('Delivery');
            $table->string('payment')->default('Cash on delivery');
            $table->string('coupon_code')->nullable();
            $table->integer('subtotal');
            $table->integer('discount')->default(0);
            $table->integer('shipping')->default(0);
            $table->integer('total');
            $table->string('status')->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
