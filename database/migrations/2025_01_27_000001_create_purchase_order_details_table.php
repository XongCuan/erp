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
        Schema::create('purchase_order_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_order_id');
            $table->string('detail_code')->nullable(); // Mã chi tiết đơn đặt hàng
            $table->unsignedBigInteger('quote_request_detail_id')->nullable(); // Mã chi tiết yêu cầu báo giá
            $table->unsignedBigInteger('inter_id')->nullable(); // Inter lấy giá
            $table->unsignedBigInteger('quote_request_id')->nullable(); // Mã yêu cầu báo giá
            $table->text('product_description')->nullable(); // Mô tả sản phẩm
            $table->string('invoice_name_sales')->nullable(); // Tên xuất hóa đơn_Sales
            $table->unsignedBigInteger('brand_id')->nullable(); // Hãng
            $table->string('origin')->nullable(); // Xuất xứ
            $table->string('unit')->nullable(); // Đơn vị tính
            $table->decimal('quoted_quantity', 15, 2)->default(0); // Số lượng báo giá ra
            $table->decimal('customer_order_quantity', 15, 2)->default(0); // Số lượng khách đặt
            $table->string('currency')->nullable(); // Đơn vị tiền tệ
            $table->decimal('net_unit_price', 15, 2)->default(0); // Đơn giá net
            $table->decimal('total_net_unit_price', 15, 2)->default(0); // Tổng đơn giá net
            $table->decimal('net_unit_price_vnd', 15, 2)->default(0); // Đơn giá net (VND)
            $table->decimal('total_net_unit_price_vnd', 15, 2)->default(0); // Tổng đơn giá net (VND)
            $table->decimal('po_unit_price', 15, 2)->default(0); // Đơn giá PO
            $table->decimal('total_po_unit_price', 15, 2)->default(0); // Tổng đơn giá PO
            $table->string('delivery_time')->nullable(); // Thời gian giao hàng
            $table->decimal('com_percent', 5, 2)->default(0); // COM (%)
            $table->decimal('com_vnd', 15, 2)->default(0); // COM (VND)
            $table->decimal('total_com', 15, 2)->default(0); // Tổng COM
            $table->text('sale_note')->nullable(); // Ghi chú sale
            $table->timestamps();
            
            $table->foreign('purchase_order_id')->references('id')->on('purchase_orders')->onDelete('cascade');
            $table->foreign('quote_request_detail_id')->references('id')->on('quote_request_details')->onDelete('set null');
            $table->foreign('inter_id')->references('id')->on('admins')->onDelete('set null');
            $table->foreign('quote_request_id')->references('id')->on('quote_requests')->onDelete('set null');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_details');
    }
};

