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
            $table->decimal('unit_cost', 15, 2)->default(0)->after('unit_price'); // Đơn giá chi phí
            $table->decimal('import_tax_percent', 5, 2)->default(0)->after('unit_cost'); // % Thuế nhập khẩu
            $table->decimal('import_tax', 15, 2)->default(0)->after('import_tax_percent'); // Thuế NK
            $table->decimal('profit_margin_percent', 5, 2)->default(0)->after('import_tax'); // Tỷ lệ lợi nhuận %
            $table->string('delivery_time_exw')->nullable()->after('delivery_time'); // Delivery time EXW term
            $table->string('delivery_time_ddp')->nullable()->after('delivery_time_exw'); // Delivery time DDP term
            $table->text('inter_note')->nullable()->after('sale_manager_note'); // Ghi chú Inter
            $table->text('manager_note')->nullable()->after('inter_note'); // Ghi chú Manager
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_request_details', function (Blueprint $table) {
            $table->dropColumn([
                'unit_cost',
                'import_tax_percent',
                'import_tax',
                'profit_margin_percent',
                'delivery_time_exw',
                'delivery_time_ddp',
                'inter_note',
                'manager_note'
            ]);
        });
    }
};

