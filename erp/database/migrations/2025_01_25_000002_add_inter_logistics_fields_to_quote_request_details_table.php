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
        Schema::table('quote_request_details', function (Blueprint $table) {
            // Điều khoản giao hàng (ví dụ: EXW USA (hq))
            $table->string('delivery_term')->nullable()->after('delivery_time_ddp');

            // Trọng lượng và phí vận chuyển
            $table->decimal('unit_weight_kg', 15, 3)->default(0)->after('delivery_term'); // Unit weight kgs
            $table->decimal('total_weight_kg', 15, 3)->default(0)->after('unit_weight_kg'); // Total weight kgs
            $table->decimal('gross_weight_kg', 15, 3)->default(0)->after('total_weight_kg'); // Tổng cộng trọng lượng
            $table->decimal('shipping_fee_per_kg', 15, 2)->default(0)->after('gross_weight_kg'); // Phí vận chuyển cho 1kgs

            // Phí hải quan và các phí khác
            $table->decimal('customs_fee', 15, 2)->default(0)->after('shipping_fee_per_kg'); // Phí Hải Quan
            $table->decimal('other_fee', 15, 2)->default(0)->after('customs_fee'); // Phí Khác
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_request_details', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_term',
                'unit_weight_kg',
                'total_weight_kg',
                'gross_weight_kg',
                'shipping_fee_per_kg',
                'customs_fee',
                'other_fee',
            ]);
        });
    }
};