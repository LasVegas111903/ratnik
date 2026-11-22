<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name'); $table->string('customer_email'); $table->string('customer_phone', 30);
            $table->string('delivery_method', 30); $table->text('delivery_address')->nullable();
            $table->text('pickup_address')->nullable(); $table->decimal('total_price', 10, 2);
            $table->string('payment_status', 30)->default('pending');
            $table->string('order_status', 30)->default('pending');
            $table->timestamps(); $table->index('order_status'); $table->index('created_at');
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); }
};
