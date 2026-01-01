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
        Schema::create('debt_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('debt_id');
            $table->date('payment_date')->nullable(); // Ngày thanh toán
            $table->decimal('payment_amount', 15, 2)->default(0); // Số tiền thanh toán
            $table->integer('payment_instance')->default(1); // Lần thanh toán
            $table->text('description')->nullable(); // Diễn giải/Số chứng từ
            $table->integer('overdue_days')->default(0); // Số ngày quá hạn
            $table->decimal('late_payment_fee', 15, 2)->default(0); // Chi phí sử dụng tiền thanh toán trễ
            $table->text('attached_file')->nullable(); // File đính kèm (JSON array)
            $table->timestamps();
            
            $table->foreign('debt_id')->references('id')->on('debts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debt_payments');
    }
};

