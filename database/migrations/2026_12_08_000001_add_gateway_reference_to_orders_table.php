<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'razorpay_order_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('razorpay_order_id')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        // Preserve payment records and any pre-existing gateway references.
    }
};
