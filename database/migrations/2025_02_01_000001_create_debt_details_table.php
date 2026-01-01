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
        Schema::create('debt_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('debt_id');
            $table->string('po_detail_code')->nullable(); // Mã PO chi tiết (PO230766_1)
            $table->date('order_date')->nullable(); // Ngày đặt hàng
            $table->text('product_description')->nullable(); // Mô tả sản phẩm
            $table->string('invoice_name')->nullable(); // Tên xuất hóa đơn
            $table->unsignedBigInteger('brand_id')->nullable(); // Hãng
            $table->decimal('quantity', 15, 2)->default(0); // Số lượng
            $table->string('unit')->nullable(); // Đơn vị tính
            $table->decimal('unit_price', 15, 2)->default(0); // Đơn giá
            $table->decimal('total_po_price', 15, 2)->default(0); // Tổng giá PO
            $table->decimal('vat_amount', 15, 2)->default(0); // Tiền thuế VAT
            $table->decimal('total_amount', 15, 2)->default(0); // Tổng cộng
            $table->unsignedBigInteger('purchase_order_detail_id')->nullable(); // Liên kết với PO detail
            $table->timestamps();
            
            $table->foreign('debt_id')->references('id')->on('debts')->onDelete('cascade');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('set null');
            $table->foreign('purchase_order_detail_id')->references('id')->on('purchase_order_details')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debt_details');
    }
};

