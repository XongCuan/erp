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
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->nullable(); // Mã yêu cầu báo giá (auto-generated)
            $table->unsignedBigInteger('sale_id')->nullable(); // Nhân viên sales
            $table->date('request_date')->nullable(); // Ngày yêu cầu
            $table->unsignedBigInteger('brand_id')->nullable(); // Hãng
            $table->unsignedBigInteger('customer_id')->nullable(); // Khách hàng
            $table->integer('status')->default(1); // Trạng thái
            $table->date('sales_leader_quote_date')->nullable(); // Ngày sales leader báo giá
            $table->integer('customer_type')->nullable(); // Loại KH
            $table->string('new_consultant')->nullable(); // Tư vấn mới
            $table->boolean('spare_parts')->default(false); // Spare parts
            $table->string('project')->nullable(); // Dự án
            $table->text('attached_files')->nullable(); // File đính kèm (JSON array)
            $table->timestamps();
            
            $table->foreign('sale_id')->references('id')->on('admins')->onDelete('set null');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('set null');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};

