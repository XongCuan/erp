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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique()->nullable(); // Số PO
            $table->date('po_date')->nullable(); // Ngày PO
            $table->unsignedBigInteger('sale_id')->nullable(); // Nhân viên sale
            $table->date('order_date')->nullable(); // Ngày đặt hàng
            $table->unsignedBigInteger('customer_id')->nullable(); // Khách hàng
            $table->unsignedBigInteger('payment_method_id')->nullable(); // Phương thức thanh toán
            $table->unsignedBigInteger('quote_request_id')->nullable(); // Báo giá (liên kết với quote_request)
            $table->integer('status')->default(1); // Trạng thái chung
            $table->text('customer_po_file')->nullable(); // File PO Khách hàng (JSON array)
            $table->text('nameplate_file')->nullable(); // File nameplate (JSON array)
            $table->timestamps();
            
            $table->foreign('sale_id')->references('id')->on('admins')->onDelete('set null');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');
            $table->foreign('quote_request_id')->references('id')->on('quote_requests')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};

