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
            // Đơn giá vào + đơn giá chi phí (unit_price + unit_cost)
            $table->decimal('input_price_plus_cost', 15, 2)->default(0)->after('unit_cost');
            // Đơn giá vào + đơn giá chi phí + thuế NK (input_price_plus_cost + import_tax)
            $table->decimal('price_with_tax', 15, 2)->default(0)->after('import_tax');
            // Unit price cuối cùng sau khi tính toán (final_unit_price)
            $table->decimal('final_unit_price', 15, 2)->default(0)->after('profit_margin_percent');
            // Số lượng cho Leader (quantity_leader)
            $table->decimal('quantity_leader', 15, 2)->default(0)->after('final_unit_price');
            // Tổng cộng cho Leader (total_leader)
            $table->decimal('total_leader', 15, 2)->default(0)->after('quantity_leader');
            // Tổng chi phí vận chuyển (total_shipping_cost)
            $table->decimal('total_shipping_cost', 15, 2)->default(0)->after('shipping_fee_per_kg');
            // Tổng cộng chi phí (total_cost)
            $table->decimal('total_cost', 15, 2)->default(0)->after('other_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_request_details', function (Blueprint $table) {
            // Kiểm tra và drop các cột nếu tồn tại
            $columnsToDrop = [];
            
            if (Schema::hasColumn('quote_request_details', 'input_price_plus_cost')) {
                $columnsToDrop[] = 'input_price_plus_cost';
            }
            if (Schema::hasColumn('quote_request_details', 'price_with_tax')) {
                $columnsToDrop[] = 'price_with_tax';
            }
            if (Schema::hasColumn('quote_request_details', 'final_unit_price')) {
                $columnsToDrop[] = 'final_unit_price';
            }
            if (Schema::hasColumn('quote_request_details', 'quantity_leader')) {
                $columnsToDrop[] = 'quantity_leader';
            }
            if (Schema::hasColumn('quote_request_details', 'total_leader')) {
                $columnsToDrop[] = 'total_leader';
            }
            if (Schema::hasColumn('quote_request_details', 'total_shipping_cost')) {
                $columnsToDrop[] = 'total_shipping_cost';
            }
            if (Schema::hasColumn('quote_request_details', 'total_cost')) {
                $columnsToDrop[] = 'total_cost';
            }
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};

