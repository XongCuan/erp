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
        Schema::table('quote_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('selected_inter_id')->nullable()->after('status'); // Inter được chọn để báo giá
            $table->text('cannot_quote_reason')->nullable()->after('selected_inter_id'); // Lý do không báo giá được
            $table->text('requote_request_message')->nullable()->after('cannot_quote_reason'); // Nội dung yêu cầu báo giá lại
            $table->json('confirm_messages')->nullable()->after('requote_request_message'); // Các tin nhắn confirm (JSON array)
            
            $table->foreign('selected_inter_id')->references('id')->on('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_requests', function (Blueprint $table) {
            $table->dropForeign(['selected_inter_id']);
            $table->dropColumn([
                'selected_inter_id',
                'cannot_quote_reason',
                'requote_request_message',
                'confirm_messages'
            ]);
        });
    }
};