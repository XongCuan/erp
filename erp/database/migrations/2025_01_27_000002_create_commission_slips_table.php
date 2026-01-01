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
        Schema::create('commission_slips', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_order_id');
            $table->string('slip_number')->nullable(); // Số phiếu
            $table->date('created_date')->nullable(); // Ngày lập
            $table->string('contact_person')->nullable(); // Người liên hệ
            $table->string('recipient_name')->nullable(); // Tên người nhận
            $table->string('account_number')->nullable(); // Số tài khoản
            $table->string('bank')->nullable(); // Ngân hàng
            $table->decimal('com_percent_by_contract_value', 5, 2)->default(0); // COM % theo GTHĐ
            $table->decimal('com_vnd_by_contract_value', 15, 2)->default(0); // COM VND theo GTHĐ
            $table->decimal('com_inflated_vnd', 15, 2)->default(0); // COM nâng khống VNĐ
            $table->decimal('total_com_amount', 15, 2)->default(0); // Tổng Số tiền COM
            $table->text('note')->nullable(); // Ghi chú
            $table->integer('status')->default(1); // Trạng thái
            $table->timestamps();
            
            $table->foreign('purchase_order_id')->references('id')->on('purchase_orders')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_slips');
    }
};

