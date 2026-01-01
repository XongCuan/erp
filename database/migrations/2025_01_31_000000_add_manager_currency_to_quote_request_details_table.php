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
        Schema::table('quote_request_details', function (Blueprint $table) {
            $table->string('manager_currency')->nullable()->after('currency'); // Đơn vị tiền tệ (dành cho manager nhập)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_request_details', function (Blueprint $table) {
            $table->dropColumn('manager_currency');
        });
    }
};