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
        Schema::create('quote_request_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quote_request_id');
            $table->string('detail_code')->nullable(); // Mã chi tiết
            $table->string('code')->nullable(); // Mã code
            $table->text('sale_description')->nullable(); // Mô tả sale
            $table->text('inter_description')->nullable(); // Mô tả inter
            $table->decimal('quantity', 15, 2)->default(0); // Số lượng
            $table->string('unit')->nullable(); // Đơn vị
            $table->unsignedBigInteger('brand_id')->nullable(); // Hãng
            $table->string('origin')->nullable(); // Xuất xứ
            $table->decimal('unit_price', 15, 2)->default(0); // Đơn giá
            $table->decimal('total', 15, 2)->default(0); // Tổng cộng
            $table->string('currency')->nullable(); // Đơn vị tiền tệ
            $table->string('delivery_time')->nullable(); // Thời gian giao hàng
            $table->text('sale_note')->nullable(); // Ghi chú sale
            $table->text('sale_manager_note')->nullable(); // Ghi chú sale manager
            $table->timestamps();
            
            $table->foreign('quote_request_id')->references('id')->on('quote_requests')->onDelete('cascade');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_request_details');
    }
};

