<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn('payment_method_id');
        });
        
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('customer_id'); // Phương thức thanh toán
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
        
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('payment_method_id')->nullable()->after('customer_id');
        });
    }
};

