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
            $table->decimal('advance_payment_amount', 15, 2)->nullable()->after('accountant_approved_at'); // Số tiền tạm ứng
            $table->date('advance_payment_date')->nullable()->after('advance_payment_amount'); // Ngày tạm ứng
            $table->text('remaining_payment_note')->nullable()->after('advance_payment_date'); // Ghi chú TT còn lại
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn([
                'advance_payment_amount',
                'advance_payment_date',
                'remaining_payment_note'
            ]);
        });
    }
};

