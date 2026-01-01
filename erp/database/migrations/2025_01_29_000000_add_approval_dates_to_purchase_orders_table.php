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
            $table->date('sale_leader_approved_at')->nullable()->after('status'); // Ngày Sale Leader duyệt
            $table->date('accountant_approved_at')->nullable()->after('sale_leader_approved_at'); // Ngày kế toán duyệt
            $table->date('ceo_approved_at')->nullable()->after('accountant_approved_at'); // Ngày CEO duyệt
            $table->date('warehouse_export_date')->nullable()->after('ceo_approved_at'); // Ngày xuất kho
            $table->date('completed_date')->nullable()->after('warehouse_export_date'); // Ngày hoàn thành
            $table->text('ceo_note')->nullable()->after('completed_date'); // CEO note
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn([
                'sale_leader_approved_at',
                'accountant_approved_at',
                'ceo_approved_at',
                'warehouse_export_date',
                'completed_date',
                'ceo_note'
            ]);
        });
    }
};

