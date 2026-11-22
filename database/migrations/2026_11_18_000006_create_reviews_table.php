<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('author_name'); $table->unsignedTinyInteger('rating');
            $table->text('comment'); $table->timestamps(); $table->index(['product_id', 'created_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('reviews'); }
};
