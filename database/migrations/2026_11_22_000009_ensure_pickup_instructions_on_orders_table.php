<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'pickup_instructions')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->text('pickup_instructions')->nullable()->after('pickup_address');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'pickup_instructions')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('pickup_instructions');
            });
        }
    }
};
