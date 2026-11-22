<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary(); $table->text('pickup_address');
            $table->text('pickup_instructions')->nullable(); $table->timestamp('updated_at')->nullable();
        });
    }
    public function down(): void { Schema::dropIfExists('store_settings'); }
};
