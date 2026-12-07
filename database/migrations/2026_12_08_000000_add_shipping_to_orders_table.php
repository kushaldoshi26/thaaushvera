<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'is_active')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->json('shipping_address')->nullable();
            $table->decimal('shipping_amount', 10, 2)->default(0);
        });
    }

    public function down(): void
    {
        // Preserve the catalog visibility flag because some databases may already have it.
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_address', 'shipping_amount']);
        });
    }
};
